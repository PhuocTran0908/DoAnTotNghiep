<style>
    .title-related {
        padding-bottom: 50px;
        padding-top: 50px;
        text-align: center;
        display: flex;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .title-related {
            padding-bottom: 25px;
            padding-top: 25px;
        }
    }

    .item-post .post-content {
        z-index: 73;
        position: relative;
        background-color: rgb(255, 255, 255);
        border-radius: 0px 0px 10px 10px;
        padding-top: 26px;
        padding-bottom: 26.2px;
    }

    .item-post .post-date {
        background-color: transparent;
        color: rgb(142, 142, 142);
        z-index: 74;
        position: relative;
        min-height: 15px;
        text-align: center;
        margin-left: 50%;
        width: 210px;
        left: -105px;
    }

    .item-post .post-title {
        background-color: transparent;
        margin-top: 6px;
        z-index: 78;
        position: relative;
        min-height: 26px;
        text-align: center;
    }

    .item-post .post-desc {
        color: rgb(142, 142, 142);
        z-index: 82;
        position: relative;
        background-color: transparent;
        text-align: center;
        margin-top: 8px;
    }

    .item-post #u17552-4 {
        width: 210px;
        left: -105px;
        z-index: 86;
        margin-left: 50%;
        transition-duration: 0.2s;
        background-color: transparent;
        margin-top: 14px;
        position: relative;
        min-height: 18px;
        text-align: center;
        transition-timing-function: ease;
        transition-delay: 0s;
    }

    .item-post .post-thumb {
        z-index: 72;
        opacity: 1;
        background-repeat: no-repeat;
        background-color: transparent;
        position: relative;
        background-position: center center;
        border-radius: 10px 10px 0px 0px;
    }
</style>
@if (!empty($related_post))
    @if (count($related_post) > 0)
        <div class="w-1000 h2 title-related">
            <h2 id="u5095-2">Bài viết liên quan</h2>
        </div>
        <div class="list-post w-1000 list-post-related">
            @if (!empty($related_post))
                @foreach ($related_post as $post)
                    @include('frontend.news.news-item')
                @endforeach
            @endif
        </div>

        </section>
    @endif
@endif
