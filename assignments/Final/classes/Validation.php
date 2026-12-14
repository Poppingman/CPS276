<?php 
class Validation {
  private $errors = [];

  public function checkFormat($value, $type, $customErrorMsg = null) {
    $patterns = [
      "name" => "/^[a-z\'\s-]{1,50}$/i",
      "phone" => "/^\d{3}\.\d{3}\.\d{4}$/",
      "address" => "/^[0-9]+ [a-zA-Z ]+$/",
      "zip" => "/^\d{5}(-\d{4})?$/",
      "email" => "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/",
      "none" => "/.*/",
      "city" => "/^[a-zA-Z]+$/",
      "password" => "/^(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9\s])\S{8,}$/",
      "status" => "/^(staff|admin)$/"
    ];
    $pattern = $patterns[$type] ?? "/.*/";
    if (!preg_match($pattern, $value)) {
      $errorMessage = $customErrorMsg ?? "Invalid $type format.";
      $this->errors[$type] = $errorMessage;
      return false;
    }
    return true;
  }

  public function getErrors() {
    return $this->errors;
  }

  public function hasErrors() {
    return !empty($this->errors);
  }
}
