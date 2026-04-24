<?php
    class User {
        private $name;
        public function setName($name) {
                if($this->notEmpty($name)) {
                    $this->name = $name;
                }
        }
        public function getName() {
            return $this->name;
        }
        protected function notEmpty ($str) {
            return !empty($str);
        }
    }
    class Employee extends User {
        private $surn;  
        public function setSurn($surn) {
            if($this->notEmpty($surn)) {
                $this->surn = $surn;
            }
        }
        public function getSurn() {
            return $this->surn;
        }
    }
?>