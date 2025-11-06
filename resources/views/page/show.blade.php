<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $page->meta_title ?? $page->title }}</title>
    <meta name="description" content="{{ $page->meta_description }}">
</head>
<body>
    <h1>{{ $page->title }}</h1>
    <div>{!! $page->content !!}</div>
</body>
</html>
