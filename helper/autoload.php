    <?php

    spl_autoload_register(function ($class_name) {
        // lamanu/datetime
        $tmp = explode('\\', $class_name);
        $class_clean = end($tmp);
        require DOCUMENT_ROOT . '/classes/' . $class_clean . '.php';
    });

