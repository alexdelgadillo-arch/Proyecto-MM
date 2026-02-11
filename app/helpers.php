<?php
declare(strict_types=1);

function clean_token(?string $token): string {
  $token = trim((string)$token);
  if (!preg_match('/^[a-f0-9]{16,64}$/i', $token)) return '';
  return strtolower($token);
}
