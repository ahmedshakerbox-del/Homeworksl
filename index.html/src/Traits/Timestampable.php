<?php

namespace App\Traits;

trait Timestampable {
    protected $createdAt;
    protected $updatedAt;

    public function setCreatedAt($date = null) {
        $this->createdAt = $date ?: date('Y-m-d H:i:s');
        return $this;
    }

    public function setUpdatedAt($date = null) {
        $this->updatedAt = $date ?: date('Y-m-d H:i:s');
        return $this;
    }

    public function getCreatedAt() {
        return $this->createdAt;
    }

    public function getUpdatedAt() {
        return $this->updatedAt;
    }

    public function getCreatedAtFormatted($format = 'Y-m-d H:i:s') {
        return date($format, strtotime($this->createdAt));
    }
}