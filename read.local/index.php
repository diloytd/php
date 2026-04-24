<?php
session_start();
    include "ppPmFSFRe.php";
    include "ppPmFSFWr.php";
    include "ppPmFSOC.php";
    include "ppPmFSRP.php";
    include "./test/ppPmFSSAP.php";
    include "ppPmFSFRn.php";
    include "ppPmFSFMv.php";
    include "ppPmFSFC.php";
    include "ppPmFSFRm.php";
    include "ppPmFSFOFS.php";
    include "ppPmFSFOECh.php";
    include "ppPmFSDC.php";
    include "ppPmFSDRn.php";
    include "ppPmFSDMv.php";
    include "ppPmFSDR.php";
    include "ppPmFSFDD.php";
    include "ppPmFSDPC.php";
    include "ppPmFSIM.php";
    ob_start();
    include "ppPmFSIV.php";
    $res = ob_get_clean();
    echo $res;
    require_once "ppPmFSRq.php";
    require_once "time.php";

    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
</body>
</html>