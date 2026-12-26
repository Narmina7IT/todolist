<?php

function escape($value){//safely display text in HTML
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function generateCsrfToken(){//generate a CSRF token
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(){//check the CSRF token from a submitted form
    $token = $_POST['csrf_token'] ?? '';

    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

function setFlashMessage($message, $type = 'success'){//save a flash message
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

function displayFlashMessage(){//display and remove a flash message
    if(!empty($_SESSION['flash_message'])){
        $message = escape($_SESSION['flash_message']);
        $type = escape($_SESSION['flash_type'] ?? 'success');
        echo '<div class="alert alert-' . $type . '">';
        echo $message;
        echo '</div>';
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    }
}

?>