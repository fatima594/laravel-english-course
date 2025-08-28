

 <section id="featured-programs" class="featured-programs section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Featured Programs</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

     @if (isset($categories) && !$categories->isEmpty())
    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
     <ul class="program-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
    <li data-filter="*" class="filter-active">All Programs</li>

    @foreach ($categories as $category)
        <li data-filter=".filter-{{ $category->slug }}">
            <a href="#" class="category-link" data-slug="{{ $category->slug }}">{{ $category->name }}</a>
        </li>

    @endforeach
</ul>

    </div>
@else
    <p>لا توجد تصنيفات لعرضها.</p>
@endif

<div id="programs-container" class="row g-4 isotope-container">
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
</div>





<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.category-link').click(function(e) {
        e.preventDefault();
        var slug = $(this).data('slug');

        $.ajax({
            url: '/category/ajax/' + slug,
            type: 'GET',
            success: function(data) {
                $('#programs-container').html(data.programsHtml);
                // إذا لديك pagination تقدر تحدثها هنا أيضاً
                // $('#pagination-links').html(data.paginationHtml);
            },
            error: function() {
                alert('حدث خطأ أثناء تحميل البرامج.');
            }
        });
    });
});
</script>

