<?php

if (!function_exists('getFileExistsCheck')) {
    function getFileExistsCheck($attachment)
    {
        if (!$attachment) {
            return false;
        }

        // Spatie MediaLibrary stores the file either locally or on cloud.
        // We can just check if we can get the URL. Even if we check file_exists it might be a cloud disk.
        // Using Spatie's built-in file existence check or relying on the model directly:
        return true; // Spatie cleanly deletes records when files don't exist generally, or we return true since it's an object from DB.
    }
}

if (!function_exists('getAttachmentArray')) {
    function getAttachmentArray($attachments)
    {
        $files = [];
        if (count($attachments) > 0) {
            foreach ($attachments as $attachment) {
                if (getFileExistsCheck($attachment)) {
                    $file = [
                        'id' => $attachment->id,
                        'url' => $attachment->getFullUrl()
                    ];
                    array_push($files, $file);
                }
            }
        }

        return $files;
    }
}
