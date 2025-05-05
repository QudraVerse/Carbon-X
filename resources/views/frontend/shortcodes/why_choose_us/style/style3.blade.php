<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Redesigned Accordion</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }
    
    body {
      background-color: #f5f5f5;
      color: #333;
      line-height: 1.6;
    }
    
    .why_choose_us_container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .why_choose_us_content {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      align-items: center;
    }
    
    .why_choose_us_text {
      flex: 1;
      min-width: 300px;
    }
    
    .why_choose_us_image {
      flex: 1;
      min-width: 300px;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    
    .why_choose_us_image img {
      max-width: 100%;
      height: auto;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .why_choose_us_title {
      font-size: 32px;
      color: #2c3e50;
      margin-bottom: 10px;
    }
    
    .why_choose_us_description {
      font-size: 16px;
      color: #7f8c8d;
      margin-bottom: 30px;
    }
    
    /* Accordion Styles */
    .accordion {
      margin-top: 20px;
    }
    
    .accordion-item {
      margin-bottom: 15px;
    }
    
    .accordion-toggle {
      cursor: pointer;
      padding: 15px 20px;
      background-color: #f8f9fa;
      border: 1px solid #e9ecef;
      border-radius: 6px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 600;
      color: #2c3e50;
      transition: all 0.3s ease;
    }
    
    .accordion-toggle:hover {
      background-color: #e9ecef;
    }
    
    .accordion-toggle::after {
      content: '+';
      font-size: 20px;
      transition: transform 0.3s ease;
    }
    
    .accordion-toggle.active {
      background-color: #3498db;
      color: white;
      border-radius: 6px 6px 0 0;
    }
    
    .accordion-toggle.active::after {
      content: '−';
    }
    
    .accordion-body {
      overflow: hidden;
      max-height: 0;
      transition: max-height 0.4s ease, opacity 0.3s ease;
      opacity: 0;
      background-color: #fff;
      border: 1px solid #e9ecef;
      border-top: none;
      border-radius: 0 0 6px 6px;
    }
    
    .accordion-body.active {
      opacity: 1;
    }
    
    .accordion-body p {
      padding: 15px 20px;
      margin: 0;
      color: #555;
    }
    
    @media (max-width: 768px) {
      .why_choose_us_content {
        flex-direction: column-reverse;
      }
      
      .why_choose_us_image {
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<body>
<div  id="why_choose_us3" class="why_choose_us_container">
  <div class="why_choose_us_content">
    <div class="why_choose_us_text">
      <h2 class="why_choose_us_title">{{ $title }}</h2>
      <p class="why_choose_us_description">{{ $description }}</p>
      
      <div class="accordion">
        <div class="accordion-item">
          <div class="accordion-toggle" data-target="answer1">
            {{ $node_title_1 }}
          </div>
          <div id="answer1" class="accordion-body">
            <p>{{ $node_description_1 }}</p>
          </div>
        </div>
        
        <div class="accordion-item">
          <div class="accordion-toggle" data-target="answer2">
            {{ $node_title_2 }}
          </div>
          <div id="answer2" class="accordion-body">
            <p>{{ $node_description_2 }}</p>
          </div>
        </div>
        
        <div class="accordion-item">
          <div class="accordion-toggle" data-target="answer3">
            {{ $node_title_3 }}
          </div>
          <div id="answer3" class="accordion-body">
            <p>{{ $node_description_3 }}</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="why_choose_us_image">
      <img src="./bgs/about_overview/bg_img.png" alt="Why Choose Us">
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const toggles = document.querySelectorAll(".accordion-toggle");
  toggles.forEach(toggle => {
    toggle.addEventListener("click", function () {
      // Toggle active class on the clicked header
      this.classList.toggle("active");
      
      const targetId = this.dataset.target;
      const currentBody = document.getElementById(targetId);
      
      // Close all others
      document.querySelectorAll(".accordion-body").forEach(body => {
        if (body.id !== targetId) {
          body.style.maxHeight = null;
          body.classList.remove("active");
        }
      });
      
      document.querySelectorAll(".accordion-toggle").forEach(header => {
        if (header !== this) {
          header.classList.remove("active");
        }
      });
      
      // Toggle current one
      if (currentBody.classList.contains("active")) {
        currentBody.style.maxHeight = null;
        currentBody.classList.remove("active");
      } else {
        currentBody.classList.add("active");
        currentBody.style.maxHeight = currentBody.scrollHeight + "px";
      }
    });
  });
});
</script>
</body>
</html>