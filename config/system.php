<?php

return [
  "storage_disk" => env("STORAGE_DISK", "public"),

  //pagination parameters
  "pagination_limit" => env("PAGINATION_LIMIT", 10),
  "pagination_offset" => env("PAGINATION_OFFSET", 0),
  "pagination_default_page" => env("PAGINATION_DEFAULT_PAGE", 1),

  //others
  "cc_to_system_administrator" => 1,
  "system_administrator_email_address" => "tamas198601@gmail.com",
  "cc_to_owner" => 1,
  "owner_email_address" => "gtfotoz@gmail.com"
];
