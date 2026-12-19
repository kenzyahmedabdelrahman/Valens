// : <div id="page-loader">
//   <div class="loader-spinner"></div>
//   <p class="loader-text">Loading...</p>  <!-- ⚙ CHANGE text or remove -->
// </div>

  // DOMContentLoaded fires as soon as the page HTML is fully parsed
  document.addEventListener('DOMContentLoaded', function() {
    hideLoader()
  })

  function hideLoader() {
    // ⚙ CHANGE 2000 to change the delay (1000 = 1 second, 2000 = 2 seconds)
    setTimeout(function() {
      // ⚙ CHANGE 'page-loader' if you gave the div a different id
      let loader = document.getElementById('page-loader')

      if (loader) {
        // Adding 'hidden' triggers the CSS opacity:0 fade transition
        loader.classList.add('hidden')

        // After the 0.5s fade finishes, hide the element completely
        setTimeout(function() {
          loader.style.display = 'none'
        }, 200)  // must match the CSS transition duration
      }
    }, 500)  // ⚙ CHANGE: 500ms = 0.5 second visible
  }

