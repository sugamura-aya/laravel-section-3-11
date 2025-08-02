<?php
//DateTimeオブジェクト
$date = new DateTime('1999-11-02 05:27:42');
echo $date->format('Y-m-d H:i:s');

//年
$date = new DateTime();
echo $date->format('Y');

//月
$date = new DateTime();
echo $date->format('m');

//日
$date = new DateTime();
echo $date->format('d');

//曜日
$date = new DateTime();
echo $date->format('D');

//時
$date = new DateTime();
echo $date->format('H');

//分
$date = new DateTime();
echo $date->format('i');

//秒
$date = new DateTime();
echo $date->format('s');

//様々な出力形式
//ATOM
$date = new DateTime();
echo $date->format(DateTime::ATOM);

//COOKIE
$date = new DateTime();
echo $date->format(DateTime::COOKIE);

//RSS
$date = new DateTime();
echo $date->format(DateTime::RSS);

//W3C
$date = new DateTime();
echo $date->format(DateTime::W3C);

//１年後・1年前
$date = new DateTime();
echo $date->modify('-1 years')->format('Y-m-d H:i:s');

$date = new DateTime();
echo $date->modify('1 years')->format('Y-m-d H:i:s');

//１ヶ月後・１ヶ月前
$date = new DateTime();
echo $date->modify('-1 months')->format('Y-m-d H:i:s');

$date = new DateTime();
echo $date->modify('1 months')->format('Y-m-d H:i:s');

//1日後・1日前
$date = new DateTime();
echo $date->modify('-1 days')->format('Y-m-d H:i:s');

$date = new DateTime();
echo $date->modify('1 days')->format('Y-m-d H:i:s');

//1時間後・1時間前
$date = new DateTime();
echo $date->modify('-1 hours')->format('Y-m-d H:i:s');

$date = new DateTime();
echo $date->modify('1 hours')->format('Y-m-d H:i:s');

//1分前・1分後
$date = new DateTime();
echo $date->modify('-1 minutes')->format('Y-m-d H:i:s');

$date = new DateTime();
echo $date->modify('1 minutes')->format('Y-m-d H:i:s');

//1秒後・1秒前
$date = new DateTime();
echo $date->modify('-1 seconds')->format('Y-m-d H:i:s');

$date = new DateTime();
echo $date->modify('1 seconds')->format('Y-m-d H:i:s');



