{{-- Admin Config File --}}
@php
    // Assuming $categories is an array of category objects passed from the controller
    $Carrers = App\Models\career::all(); // Example of fetching categories from the database
@endphp

<section class="shortcode-editor" style="height: 400px;">
    <div class="node-selector">
        <div class="node-input">            
            <label>title</label>
            <input name="title" value="" />
        </div>
        <div class="node-input">            
            <label>Sub-title</label>
            <input name="subtitle" value="" />
        </div>
        <div class="node-input">            
            <label>Price</label>
            <input name="price" value="" />
        </div>
        <div class="node-input">            
            <label>Details</label>
            <input name="details" value="" />
        </div>
        <div class="node-input">      
            <label>RIB</label>
            <input name="RIB" value="" />
        </div>
        <div class="node-input">
            
            <label>Bank Name</label>
            <input name="Bank_Name" value="" />
        </div>
        <label class="control-label">Style</label>
        <select name="style" class="form-control">
            <option value="style1">Style 1</option>
            <option value="style2">Style 2</option>
        </select>
    </div>
</section>