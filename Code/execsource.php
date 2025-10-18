<?php

if (isset($_POST['submit'])) {

    $host_to_ping = $_REQUEST['ip'];

    $ping_command = (stristr(php_uname('s'), 'Windows NT')) ? "ping {$host_to_ping}" : "ping -c 4 {$host_to_ping}";

    $shell_result = shell_exec($ping_command);

    echo htmlspecialchars($shell_result); 
}

?>