<?php

class Form
{
    private $action;
    private $submit;
    private $fields = [];

    public function __construct($action = "", $submit = "Simpan")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        $name,
        $label,
        $type = "text",
        $value = "",
        $required = true,
        $options = []
    ) {
        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "value" => $value,
            "required" => $required,
            "options" => $options
        ];
    }

    private function e($value)
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) .
             '" method="POST" enctype="multipart/form-data">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $label = $this->e($field["label"]);
            $value = $this->e($field["value"]);
            $type = $field["type"];
            $required = $field["required"] ? "required" : "";

            echo '<p><label for="' . $name . '">' .
                 $label . '</label><br>';

            if ($type === "textarea") {
                echo '<textarea id="' . $name .
                     '" name="' . $name . '" ' . $required .
                     '>' . $value . '</textarea>';

            } elseif ($type === "select") {
                echo '<select id="' . $name .
                     '" name="' . $name . '" ' . $required . '>';

                foreach ($field["options"] as $option) {
                    $selected = ($option === $field["value"])
                        ? "selected"
                        : "";

                    echo '<option value="' . $this->e($option) .
                         '" ' . $selected . '>' .
                         $this->e($option) . '</option>';
                }

                echo '</select>';

            } elseif ($type === "file") {
                echo '<input type="file" id="' . $name .
                     '" name="' . $name . '" accept="image/*">';

            } else {
                echo '<input type="' . $this->e($type) .
                     '" id="' . $name .
                     '" name="' . $name .
                     '" value="' . $value . '" ' .
                     $required . '>';
            }

            echo '</p>';
        }

        echo '<button type="submit">' .
             $this->e($this->submit) .
             '</button>';

        echo '</form>';
    }
}

?>