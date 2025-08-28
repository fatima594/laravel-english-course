@foreach($programs as $program)
    <div class="col-lg-6 isotope-item filter-{{ strtolower($program->level) }}" data-aos="zoom-in" data-aos-delay="100">
        <div class="program-item">
            <div class="program-badge">{{ $program->level }} Degree</div>
            <div class="row g-0">
                <div class="col-md-4">
                    <div class="program-image-wrapper">
                        <img src="{{ asset('storage/' . $program->image_path) }}" class="img-fluid" alt="{{ $program->title }}">
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="program-content">
                        <h3>{{ $program->title }}</h3>
                        <div class="program-highlights">
                            <span><i class="bi bi-clock"></i> {{ $program->duration }}</span>
                            <span><i class="bi bi-calendar3"></i> {{ $program->start_dates }}</span>
                        </div>
                        <p>{{ $program->description }}</p>
                        <a href="#" class="program-btn"><span>Learn More</span> <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
