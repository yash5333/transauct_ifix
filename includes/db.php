<?php
// Start session FIRST before anything else
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST','sql101.infinityfree.com');
define('DB_USER','if0_41309310');
define('DB_PASS','L78NM4g3ZtjwFoN');
define('DB_NAME','if0_41309310_transauct');
define('SITE_NAME','TransAuct');
define('CURRENCY','&#8377;');

$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if($conn->connect_error) {
    die('<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:sans-serif;background:#080810;color:#ff6b6b;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;flex-direction:column;gap:1rem}h2{color:#fff}code{background:#1a1a2e;padding:4px 10px;border-radius:4px}</style></head><body><h2>DB Connection Failed</h2><p>' . htmlspecialchars($conn->connect_error) . '</p></body></html>');
}
$conn->set_charset('utf8mb4');

function isLoggedIn(){ return isset($_SESSION['user_id']); }
function requireLogin(){ if(!isLoggedIn()){ $_SESSION['redirect']=$_SERVER['REQUEST_URI']??''; header('Location: /login.php'); exit; } }
function requireRole($r){ requireLogin(); if($_SESSION['role']!==$r){ header('Location: /index.php'); exit; } }
function isAdmin(){ return isset($_SESSION['role'])&&$_SESSION['role']==='admin'; }
function isSeller(){ return isset($_SESSION['role'])&&$_SESSION['role']==='seller'; }
function isBuyer(){ return isset($_SESSION['role'])&&$_SESSION['role']==='buyer'; }
function uid(){ return $_SESSION['user_id']??0; }
function fp($n){ return '&#8377;'.number_format((float)$n,0); }
function timeLeft($end){
    $d=strtotime($end)-time();
    if($d<=0)return '<span style="color:#ff6b6b">Ended</span>';
    $days=floor($d/86400);$h=floor(($d%86400)/3600);$m=floor(($d%3600)/60);
    if($days>0)return "{$days}d {$h}h";
    if($h>0)return "{$h}h {$m}m";
    return "<span style='color:#f59e0b'>{$m}m</span>";
}
function timeLeftRaw($end){ $d=strtotime($end)-time(); return $d>0?$d:0; }
function addNotification($conn,$uid,$type,$msg,$link=''){
    $stmt=$conn->prepare("INSERT INTO notifications (user_id,type,message,link) VALUES (?,?,?,?)");
    $stmt->bind_param('isss',$uid,$type,$msg,$link);
    $stmt->execute();
}
function unreadNotifs($conn,$uid){
    $r=$conn->query("SELECT COUNT(*) c FROM notifications WHERE user_id=".intval($uid)." AND is_read=0");
    return $r?$r->fetch_assoc()['c']:0;
}
function initials($name){
    $parts=explode(' ',trim($name));
    $i=strtoupper(substr($parts[0],0,1));
    if(isset($parts[1]))$i.=strtoupper(substr($parts[1],0,1));
    return $i;
}
function auctionEmoji($type,$cat=''){
    $map=['Pickup Truck'=>'&#128667;','Heavy Truck'=>'&#128667;','Bus'=>'&#128652;','Car'=>'&#128664;','Van'=>'&#128656;','Full Truckload'=>'&#128230;','Container Freight'=>'&#128674;','Part Truckload'=>'&#128236;','Air Freight'=>'&#9992;'];
    return $map[$cat]??($type==='vehicle'?'&#128667;':'&#128230;');
}
