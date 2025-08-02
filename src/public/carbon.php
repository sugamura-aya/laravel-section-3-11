<?php
require '../vendor/autoload.php';

use Carbon\Carbon;

//Carbonオブジェクト

//年
$dt = Carbon::now();
echo $dt->year;

//月
$dt = Carbon::now();
echo $dt->month;

//日
$dt = Carbon::now();
echo $dt->day;

//時
$dt = Carbon::now();
echo $dt->hour;

//分
$dt = Carbon::now();
echo $dt->minute;

//秒
$dt = Carbon::now();
echo $dt->second;

//１年後・1年前
$dt = Carbon::now();
echo $dt->addYear();

$dt = Carbon::now();
echo $dt->subYear();

//１月後・1月前
$dt = Carbon::now();
echo $dt->addMonth();

$dt = Carbon::now();
echo $dt->subMonth();

//１日後・1日前
$dt = Carbon::now();
echo $dt->addDay();

$dt = Carbon::now();
echo $dt->subDay();

//１時間後・1時間前
$dt = Carbon::now();
echo $dt->addHour();

$dt = Carbon::now();
echo $dt->subHour();

//１分後・1分前
$dt = Carbon::now();
echo $dt->addMinute();

$dt = Carbon::now();
echo $dt->subMinute();

//１秒後・1秒前
$dt = Carbon::now();
echo $dt->addSeconds();

$dt = Carbon::now();
echo $dt->subSeconds();