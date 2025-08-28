    <!-- Header Section -->

    @section('header')
    @include('user.header')
    @show

     @section('heaslider')
    @include('user.heaslider')
    @show

    <!-- About Section -->
    @section('about')
    @include('user.about')
    @show
    <!-- Featured Programs Section -->
   @yield('content')


  @section('featurePrograms')
    @include('user.featurePrograms')
    @show
    <!-- Students Life Block Section -->
     @section('studentsLife')
    @include('user.studentsLife')
    @show
    <!-- Testimonials Section -->
     @section('testimonial')
    @include('user.testimonial')
    @show

      <!-- Section Title -->

   @section('news')
    @include('user.news')
    @show
    <!-- Events Section -->
     @section('training')
    @include('user.training')
    @show



    <!-- Footer Section -->

    @section('footer')
    @include('user.footer')
    @show
