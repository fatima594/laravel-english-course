<div class="container section-title" data-aos="fade-up">
        <h2>Recent News</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">
       @foreach($posts as $post)

          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <article>

              <div class="post-img">
             <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}"  class="img-fluid">

              </div>

              <p class="post-category">{{$post->type}}</p>



              <div class="d-flex align-items-center">
                <img src="{{ Storage::url($post->smalimage) }}" alt="{{ $post->title }}"  alt="{{ $post->title }}" class="img-fluid post-author-img flex-shrink-0">
                <div class="post-meta">
                  <p class="post-author">{{$post->name}}</p>
                  <p class="post-date">
                    <time datetime="2022-01-01">{{ $post->created_at->format('F d, Y') }}</time>
                  </p>
                </div>
              </div>


            </article>

          </div><!-- End post list item -->

        @endforeach



        </div><!-- End recent posts list -->

      </div>

    </section><!-- /Recent News Section -->
