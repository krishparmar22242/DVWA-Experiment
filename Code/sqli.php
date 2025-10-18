<?php

if (isset($_REQUEST['Submit'])) {

    $targetId = $_REQUEST['id'];
    $outputHtml = ""; 

    switch ($_DVWA['SQLI_DB']) {
        case MYSQL:
            $preparedStatement = mysqli_prepare($GLOBALS["___mysqli_ston"], "SELECT first_name, last_name FROM users WHERE user_id = ?");
            mysqli_stmt_bind_param($preparedStatement, "s", $targetId);
            mysqli_stmt_execute($preparedStatement);
            mysqli_stmt_bind_result($preparedStatement, $firstName, $surname);

            if (mysqli_stmt_fetch($preparedStatement)) {
                $outputHtml = "ID: {$targetId}<br />First name: {$firstName}<br />Surname: {$surname}";
            }
            mysqli_stmt_close($preparedStatement);
            mysqli_close($GLOBALS["___mysqli_ston"]);
            break;

        case SQLITE:
            global $sqlite_db_connection;

            $vulnerableQuery = "SELECT first_name, last_name FROM users WHERE user_id = '{$targetId}';";

            try {
                $queryResult = $sqlite_db_connection->query($vulnerableQuery);
                if ($queryResult) {
                    while ($record = $queryResult->fetchArray()) {
                        $outputHtml .= "<pre>ID: {$record['first_name']}<br />Surname: {$record['last_name']}</pre>";
                    }
                }
            } catch (Exception $e) {
                $outputHtml = "An error occurred: " . $e->getMessage();
            }
            break;
    }

    if ($outputHtml) {
        echo '<strong>--- Database Response ---</strong><br><br>' . $outputHtml;
    } else {
        echo 'User not found or no results returned.';
    }
    echo '</div>';

}

?>