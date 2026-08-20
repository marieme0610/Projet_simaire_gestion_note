<?php

readonly class Pagable{

    public function __construct(
        public ?int $page = null,
        public ?int $limit = null)
    {}

}