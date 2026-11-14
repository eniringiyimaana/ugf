<?php
class Validation {
    public static function required($value, $field) {
        if (empty($value)) {
            return "$field is required.";
        }
        return true;
    }
    public static function email($value) {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return "Invalid email format.";
        }
        return true;
    }
    public static function minLength($value, $length, $field) {
        if (strlen($value) < $length) {
            return "$field must be at least $length characters.";
        }
        return true;
    }
}