<?php
/**
 * class/Form.php - class library untuk membangun form secara dinamis.
 * Mendukung tipe: text, password, email, number, date, textarea,
 * select, radio, checkbox - plus atribut required, nilai default,
 * dan pengisian ulang nilai lama (old) setelah validasi gagal.
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $old  = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * @param string $name     nama input
     * @param string $label    label input
     * @param string $type     tipe input (text, password, email, number,
     *                          date, textarea, select, radio, checkbox)
     * @param array  $options  pilihan untuk select/radio/checkbox
     * @param bool   $required wajib isi atau tidak
     * @param mixed  $value    nilai default / nilai awal
     */
    public function addField($name, $label, $type = "text", $options = [],
                             $required = false, $value = "")
    {
        $allowed = ["text", "password", "email", "number", "date", "hidden",
                    "textarea", "select", "radio", "checkbox"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "required" => (bool)$required,
            "value"    => $value
        ];
    }

    /** Simpan nilai lama (hasil POST) agar input tidak hilang saat gagal. */
    public function setOld(array $data)
    {
        $this->old = $data;
    }

    /** Simpan daftar pesan error validasi per nama field. */
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    /** Nilai untuk sebuah field: data POST dulu, lalu nilai default. */
    private function nilai($field)
    {
        $name = $field["name"];
        if (array_key_exists($name, $this->old)) {
            return $this->old[$name];
        }
        return $field["value"];
    }

    public function displayForm()
    {
        if (!empty($this->errors)) {
            echo '<ul class="error-list">';
            foreach ($this->errors as $msg) {
                echo '<li class="error">' . $this->e($msg) . '</li>';
            }
            echo '</ul>';
        }

        echo '<form action="' . $this->e($this->action) . '" method="POST" class="form-oop">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req  = $field["required"] ? ' required' : '';
            $err  = isset($this->errors[$field["name"]]) ? ' class="is-invalid"' : '';

            if ($field["type"] === "hidden") {
                echo '<input type="hidden" name="' . $name . '" value="'
                    . $this->e($this->nilai($field)) . '">';
                continue;
            }

            echo '<tr><td><label>' . $this->e($field["label"])
                . ($field["required"] ? ' <span class="wajib">*</span>' : '')
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . $err . '>'
                        . $this->e($this->nilai($field)) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . $err . '>';
                    echo '<option value="">-- Pilih --</option>';
                    $nilai = $this->nilai($field);
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$nilai === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    $nilai = (string)$this->nilai($field);
                    foreach ($field["options"] as $v => $label) {
                        $checked = ($nilai !== "" && $nilai === (string)$v) ? ' checked' : '';
                        echo '<label class="pilihan"><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $checked . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $nilai = $this->nilai($field);
                    $nilai = is_array($nilai) ? $nilai : [$nilai];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, array_map("strval", $nilai), true)
                            ? ' checked' : '';
                        echo '<label class="pilihan"><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $checked . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . $err . '>';
                    break;

                case "email":
                    echo '<input type="email" name="' . $name . '" value="'
                        . $this->e($this->nilai($field)) . '"' . $req . $err . '>';
                    break;

                case "number":
                    echo '<input type="number" name="' . $name . '" value="'
                        . $this->e($this->nilai($field)) . '"' . $req . $err . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($this->nilai($field)) . '"' . $req . $err . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($this->nilai($field)) . '"' . $req . $err . '>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit)
            . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
