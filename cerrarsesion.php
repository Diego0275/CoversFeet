<?php
session_start();
session_destroy();
echo "saliendo\n";
echo 'META HTTP-EQUIV="REFRESH" CONTENT="5;URL=index.php">';
?>