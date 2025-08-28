<section id="students-life-block" class="students-life-block section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Students Life</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center gy-4">
          <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
            <div class="students-life-img position-relative">
              <img src="assets/img/education/education-square-11.webp" class="img-fluid rounded-4 shadow-sm" alt="Students Life">
              <div class="img-overlay">
                <h3>Discover Campus Life</h3>
                <a href="students-life.html" class="explore-btn">Explore More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
            <div class="students-life-content">

              <div class="row g-4 mb-4">
                @foreach($activities as $activity)

                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="200">
                  <div class="student-activity-item">
                    <div class="icon-box">
                    <img src="{{ asset('storage/' . $activity->icone) }}" alt="Icon" width="50" height="50">
                     </div>
                    <h4>{{$activity->title}}</h4>
                    <p>{{$activity->body}}</p>
                  </div>
                </div>

                @endforeach

              </div>

              <div class="students-life-cta" data-aos="fade-up" data-aos-delay="600">
                {{-- <a href="students-life.html" class="btn btn-primary">View All Student Activities</a> --}}
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Students Life Block Section -->
