<?php

readonly class FilterSearch{

    public function __construct(
        public ?int $classe_id = null,
        public ?int $statut_id = null,
        public ?string $search = null
    )
    {}

}