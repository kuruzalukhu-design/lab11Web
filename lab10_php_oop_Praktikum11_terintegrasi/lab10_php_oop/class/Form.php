<?php
class Form {
    private $action;
    private $method;
    private $fields = [];

    public function __construct($action, $method = "POST") {
        $this->action = $action;
        $this->method = $method;
    }

    public function addField($name, $label, $type = "text") {
        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type
        ];
    }

   public function displayForm() {
    echo "<form action='{$this->action}' method='{$this->method}'>";

    foreach ($this->fields as $field) {
        echo "<label>{$field['label']}</label><br>";

        if ($field['type'] == "textarea") {
            echo "<textarea name='{$field['name']}'></textarea>";

        } elseif ($field['type'] == "select") {
            echo "<select name='{$field['name']}'>";
            foreach ($field['options'] as $option) {
                echo "<option value='$option'>$option</option>";
            }
            echo "</select>";

        } elseif ($field['type'] == "radio") {
            foreach ($field['options'] as $option) {
                echo "<input type='radio' name='{$field['name']}' value='$option'> $option ";
            }

        } elseif ($field['type'] == "checkbox") {
            foreach ($field['options'] as $option) {
                echo "<input type='checkbox' name='{$field['name']}[]' value='$option'> $option ";
            }

        } else {
            echo "<input type='{$field['type']}' name='{$field['name']}'>";
        }

        echo "<br><br>";
    }

    echo "<button type='submit'>Kirim</button>";
    echo "</form>";
}

    public function addTextarea($name, $label) {
    $this->fields[] = [
        "name" => $name,
        "label" => $label,
        "type" => "textarea"
    ];
}

public function addSelect($name, $label, $options) {
    $this->fields[] = [
        "name" => $name,
        "label" => $label,
        "type" => "select",
        "options" => $options
    ];
}

public function addRadio($name, $label, $options) {
    $this->fields[] = [
        "name" => $name,
        "label" => $label,
        "type" => "radio",
        "options" => $options
    ];
}

public function addCheckbox($name, $label, $options) {
    $this->fields[] = [
        "name" => $name,
        "label" => $label,
        "type" => "checkbox",
        "options" => $options
    ];
}
}
?>