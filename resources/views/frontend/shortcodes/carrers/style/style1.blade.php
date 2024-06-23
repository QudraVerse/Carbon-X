@php
    $jobcategories = App\Models\JobCategories::all();
    $careercategories = App\Models\careerCategories::all();
@endphp

<section class="featured_article_style1 global_container">

    <div class="featured_article_style1-title">
        <x-blog-icon></x-blog-icon>
        <h2 class="featured_article_style1-title-h2">{{ $title }}</h2>
    </div>

    <div id="filtered_data">
        @foreach($Carrerss as $career)
        <div class="featured_article_style1-featured">          
            <div class="featured_article_style1-featured-text">
                <h3>{{ $career->title }}</h3>
                <p>description: {{ $career->description }}</p>
                <p>requirements: {{ $career->requirements }}</p>
                <p>location: {{ $career->location }}</p>
                <p>time: {{ $career->time }}</p>
                <p>jobCategory: {{ $career->jobCategory->name }}</p>
                <p>careerCategory: {{ $career->careerCategory->name }}</p>

                @if($career->is_job_offer)
                    <button text='I am applying' onclick="showApplicationForm('{{ $career->id }}')">I am applying</button>
                @endif

                <div class="applicationForm" id="applicationForm{{ $career->id }}" style="display: none;">
                    <form action="{{ route('jobapplication.userstore') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Hidden input for the career ID -->
                        <input type="hidden" name="career_id" value="{{ $career->id }}">

                        <div>
                            <label for="name">Name *</label>
                            <input type="text" name="name" required>
                        </div>
                        <div>
                            <label for="email">Email *</label>
                            <input type="email" name="email" required>
                        </div>
                        <div>
                            <label for="phone">Phone *</label>
                            <input type="text" name="phone" required>
                        </div>
                        <div>
                            <label for="cv">CV *</label>
                            <input type="file" name="cv" accept=".pdf" required>
                            <img class="cvPreview" src="#" alt="CV Preview" style="width: 24px; height: 24px;">
                        </div>
                        <div>
                            <label for="message">Message</label>
                            <textarea name="message"></textarea>
                        </div>
                        
                        <!-- Hidden input for the status (default: published) -->
                        <input type="hidden" name="status" value="published">

                        <div>
                            <button type="submit">Submit</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
        @endforeach
    </div>

    <script>
        // Function to display the job application form for a specific career
        function showApplicationForm(careerId) {
            // Hide all existing application forms except the one for the selected career
            document.querySelectorAll('.applicationForm').forEach(function(form) {
                form.style.display = 'none';
            });
            document.getElementById('applicationForm' + careerId).style.display = 'block';
        }
    
        // Function to handle file preview
        document.querySelectorAll('input[name="cv"]').forEach(function(cvInput) {
            cvInput.addEventListener('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    cvInput.nextElementSibling.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
    
</section>
