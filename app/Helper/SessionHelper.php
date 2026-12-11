<?php

if (!function_exists('SessionMessage')) {
    function SessionMessage(string $type, string $message): void
    {
        session()->now($type, $message);
    }
}
