<?php
$basePath = 'photos/';
$realBasePath = __DIR__ . '/photos/';

$userpath = $basePath . $_GET['album'];
$start = $_GET['start'];
$count = $_GET['count'];

$realUserPath = realpath($userpath);
// echo $realUserPath;

if ($realUserPath === false || strpos($realUserPath, $realBasePath) !== 0) {
  //Directory Traversal!
  // echo $realBasePath;
  die('Album Error');
} else {
  //Good path!
  $images = glob("$userpath/*.{apng,png,avif,gif,jpg,JPG,jpeg,jfif,pjpeg,pjp,svg,webp}", GLOB_BRACE); // Adjust extensions as needed
  $slice = array_slice($images,$start, $count);
  header('Content-Type: application/json');
  echo json_encode($slice);
}
?>