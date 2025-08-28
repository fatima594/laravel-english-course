<section id="english-courses" class="courses section py-5 bg-light">

  <!-- Section Title -->
  <div class="container section-title text-center mb-5" data-aos="fade-up">
    <h2 class="fw-bold">Video Training Courses</h2>
    <p class="text-muted">Buy top-quality video courses and start improving your skills today.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <!-- Cards Row -->
    <div class="row g-4">
      @foreach($trainings as $training)
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 shadow border-0 rounded-4 overflow-hidden">

            <!-- Video Section -->
            <div class="position-relative">
              <video controls class="w-100" style="height: 230px; object-fit: cover;">
                <source src="{{ asset('assets/img/healthyfood.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
              </video>
              <span class="position-absolute top-0 start-0 bg-danger text-white px-3 py-1 rounded-bottom-end">
                Training Video
              </span>
            </div>

            <!-- Card Content -->
            <div class="card-body">
              <span class="badge bg-success mb-2">{{ $training->category->name }}</span>
              <h5 class="card-title fw-bold">{{ $training->title }}</h5>
              <p class="card-text small text-muted">{{ Str::limit($training->description, 100) }}</p>

              <ul class="list-unstyled mb-3">
                <li><i class="bi bi-clock text-primary me-2"></i>{{ $training->start_date }}</li>
                <li><i class="bi bi-geo-alt text-danger me-2"></i>{{ $training->location }}</li>
              </ul>

              <div class="text-center">
                <form action="{{ route('process.payment', $training->id) }}" method="GET">
                  @csrf
                  <button type="submit" class="btn btn-outline-danger w-100 fw-bold">
                    Buy Now - ${{ $training->price }}
                  </button>
                </form>
              </div>
            </div>

          </div>
        </div>
      @endforeach
    </div>

    <!-- View All Courses Button -->
    <div class="text-center mt-5">
      <a href="#" class="btn btn-dark px-5 py-2 rounded-pill">View All Courses</a>
    </div>

  </div>

</section>
