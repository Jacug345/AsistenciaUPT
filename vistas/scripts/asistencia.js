// Create a new Instascan Scanner object with the specified settings
var scanner = new Instascan.Scanner({
    continuous: true, // Continuous scanning
    video: document.getElementById('preview'), // Video element to display the scanner preview
    mirror: false, // Don't mirror the image in the scanner
    captureImage: false, // Don't capture the image
    backgroundScan: false, // Don't scan in the background
    refractoryPeriod: 5000, // Refractory period of 5 seconds
    scanPeriod: 5 // Scan period of 5 milliseconds
  });
  
  // Add a 'scan' event to the scanner that is triggered when a code is scanned
  scanner.addListener('scan', function(content) {
    // Make a POST request to the PHP script to register attendance with the scanned code
    $.post("../controlador/Asistencia.php?op=registrar", {
      "codigo": content
    }, function(data) {
      // Display a success notification using the SweetAlert library
      Swal.fire({
        title: "Asistencia",
        text: data,
        icon: "success"
      });
    });
  });
  
  // Function to start the camera and begin scanning QR codes
function iniciaCamara() {
    // Get available cameras and start scanning using the last camera found
    Instascan.Camera.getCameras().then(function (cameras) {
      if (cameras.length > 0) {
        self.activeCameraId = cameras[0].id;
        self.scanner.start(cameras[0]);
 
      } else {
        alert('No camera found');
        console.error('No camera found.');
      }
    }).catch(function (e) {
      console.error(e);
    });
    document.getElementById("preview").style.width = "80%";
  }

  function apagaCamara(){
    scanner.stop();

    document.getElementById("preview").style.width = "0%";
  }