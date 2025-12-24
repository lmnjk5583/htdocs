<?php
    $con=mysqli_connect('localhost','root','12341234','sqlDB') or die ('MySql 접속 실패');

    $sql="
        CREATE TABLE userTbl1
        ( userID    char(8) not null primary key,
          name      varchar(10) not null,
          birthYear  INT not null,
          addr       char(2) not null,
          mobile1   char(3),
          mobile3   char(8),
          height    smallint,
          mDate     date) ";


    $ret = mysqli_query($con, $sql);

    if($ret) {
        echo "userTbl1이 성공적으로 생성됨";
    }
    else {
        echo "userTbl1 생성 실패", "<br>";
        echo "실패 원인 : ".mysqli_error($con);
    }

    mysqli_close($con);
?>