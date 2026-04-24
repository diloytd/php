<?php
    header("Content-Type:text/plain");
    header('X-Debug-Request-Method: ' . $_SERVER['REQUEST_METHOD']);
    header('X-Powered-By:office');
    print_r(headers_list());