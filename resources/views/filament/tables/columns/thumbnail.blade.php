@php
    $record = $getRecord();
    $thumbnailUrl = 'https://placehold.co/80x60/E2E8F0/334155?text=No+Media';

    if ($record->media_type === 'image' && $record->image_path) {
        $thumbnailUrl = Illuminate\Support\Facades\Storage::url($record->image_path);
    } elseif ($record->media_type === 'video' && $record->video_link) {
        parse_str( parse_url( $record->video_link, PHP_URL_QUERY ), $youtubeVars );
        $youtubeVideoId = $youtubeVars['v'] ?? null;
        if (!$youtubeVideoId && str_contains($record->video_link, 'youtu.be/')) {
            $youtubeVideoId = Illuminate\Support\Str::afterLast($record->video_link, 'youtu.be/');
            $youtubeVideoId = Illuminate\Support\Str::before($youtubeVideoId, '?');
        }
        if ($youtubeVideoId) {
            $thumbnailUrl = "https://img.youtube.com/vi/{$youtubeVideoId}/mqdefault.jpg";
        }
    }
@endphp

<img src="{{ $thumbnailUrl }}" alt="Thumbnail" class="h-16 w-24 object-cover rounded-md">