@php
    $blogscategories = App\Models\BlogsCategories::all();
@endphp

<section>
    <h2 >{{ $title }}</h2>
    <p >{{ $description }}</p>

    <!--loop of all blogs selected need desgin-->
                @foreach($Blogss as $Blog)

                        <h3>{{ $Blog->category->name }}</h3> <!-- Display category name -->
                        <h3>{{ $Blog->title }}</h3>
                        <h3>{{ $Blog->content }}</h3>

                        
                        <!--img blog-->
                                @php
                                    $imageArray = json_decode($Blog->image, true);
                                    $firstImage = isset($imageArray[0]) ? $imageArray[0] : null;
                                @endphp
                        
                                @if($firstImage)
                                    <img src="{{ asset('storage/Images/general/' . $firstImage) }}" alt="Brand Image">
                                    @else
                                    No image available
                                @endif
                        <!--img blog-->

                        <h3>{{ $Blog->views }}</h3><!-- u can delete it if u want -->
                        <h3>{{ $Blog->status }}</h3><!--u can delete it if u want -->

                @endforeach
    <!--loop of all blogs selected need desgin-->
</section>           