    <?php

    spl_autoload_register(function ($class_name) {
        // lamanu/datetime
        $tmp = explode('\\', $class_name);
        $class_clean = end($tmp);
        $folder = strtolower($tmp[count($tmp) - 2]);
        require DOCUMENT_ROOT . '/src/' . $folder . '/' . $class_clean . '.php';
    });
