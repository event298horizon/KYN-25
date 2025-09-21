<style>
    .loverSandySection {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
        /* padding: 50px 0; */
    }

    .loverSandy_video_sec {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        background: #f8f5f2;
        padding: 10px;
        text-align: center;
    }

    .loverSandy_video_sec img {
        width: 100%;
        user-select: none;
        border-radius: 10px;
    }

    .play-button {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 50px;
        height: 50px;
        background: rgba(255, 0, 0, 0.8);
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .play-button::before {
        content: '';
        color: white;
        font-size: 20px;
        font-weight: bold;
    }
</style>

@php
    $youtubeLink = DB::table('website_youtube_vdo')
    ->where('wyv_status',0)
    ->get();
@endphp
<div class="loverSandySection py-4">
    <div class="row m-0 justify-content-center">
        @foreach($youtubeLink as $link)
        <div class="col-10 col-md-3 px-1">
            <div class="loverSandy_video_sec">
                <video class="rounded-4 overflow-hidden lazy-video" playsinline muted loop>
                    <source data-src="{{ $link->wyv_embed_code }}" type="video/mp4">
                </video>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let lazyVideos = document.querySelectorAll("video.lazy-video");

        if ("IntersectionObserver" in window) {
            let lazyVideoObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        let video = entry.target;
                        let source = video.querySelector("source");
                        
                        if (source && source.dataset.src) {
                            source.src = source.dataset.src;
                            video.load();
                            video.play();
                        }

                        lazyVideoObserver.unobserve(video);
                    }
                });
            });

            lazyVideos.forEach(function(lazyVideo) {
                lazyVideoObserver.observe(lazyVideo);
            });
        }
    });
</script>
