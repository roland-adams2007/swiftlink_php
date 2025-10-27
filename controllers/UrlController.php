<?php

class UrlController
{
    public function shortenUrl($conn, $data)
    {
        $url = $data['url'] ?? null;
        if (empty($url)) {
            echo getmessage(400, 'Url is required');
            exit;
        }

        $existingUrl = query($conn, 'SELECT original_url, alias FROM urls WHERE original_url = :url OR alias = :url LIMIT 1', [':url' => $url]);

        if (!empty($existingUrl) && $existingUrl[0]['alias']) {
            echo getmessage(200, 'Url already shortened', ['shortenUrl' => $existingUrl[0]['alias']]);
            exit;
        }

        $alias = $_ENV['APP_URL'] . '/' . substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);


        $inserted =  insert($conn, 'urls', ['original_url' => $url, 'created_at' => date('Y-m-d H:i:s'), 'alias' => $alias]);

        if (!$inserted) {
            echo getmessage(400, 'Unable to shorten url');
            exit;
        }

        echo getmessage(200, 'Url shortened successfully', ["shortenUrl" => $alias]);
        exit;
    }


    public function findAlias($conn, $data)
    {
        $alias = $data['alias'] ?? null;

        if (empty($alias)) {
            echo getmessage(400, 'Shorten url is required');
            exit;
        }

        $existingUrl =  select($conn, 'urls', ['alias' => $alias]);
        if (empty($existingUrl)) {
            echo getmessage(404, 'Url not found');
            exit;
        }

        echo getmessage(200, 'Retrived', ['orginalUrl' => $existingUrl[0]['original_url']]);
        exit;
    }
}
