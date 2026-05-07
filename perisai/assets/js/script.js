// function sidebar() {
//   const openButton = document.querySelector('[data-sidebar="button-sidebar"]')
//   const closeButton = document.querySelector('[data-sidebar="button-close"]')
//   const sidebar = document.querySelector("[data-sidebar='sidebar']")

//   openButton.addEventListener('click', function() {
//     if(!sidebar.classList.contains('active')) {
//       sidebar.classList.add('active')
//     }
//   })

//   closeButton.addEventListener('click', function() {
//     if(sidebar.classList.contains('active')) {
//       sidebar.classList.remove('active')
//     }
//   })

//   // window.addEventListener('click', function() {
//   //   if(sidebar.classList.contains('active')) {
//   //     sidebar.classList.remove('active')
//   //   }
//   // })
// }


// function changeProfile() {
//   const imgProfile = document.querySelector("[data-profile='img-profile']")
//   const inputProfile = document.querySelector("[data-profile='input-profile']")
//   const reader = new FileReader();
  
//   reader.onload = (event) => {
//     imgProfile.src = event.target.result;
//   }
  
//   inputProfile.addEventListener('change', function(e) {
//     const input = e.target.files[0]
    
//     reader.readAsDataURL(input);
//   })
// }

const toggleButton = document.querySelector('[data-sidebar="button-sidebar"]')
const toggleButton2 = document.querySelector('[data-sidebar="button-close"]')
const myElement = document.querySelector("[data-sidebar='sidebar']")
// const myElementCopy = document.querySelector("[data-sidebar='button-copy']")

// Add an event listener to the button
toggleButton2.addEventListener("click", function () {
  // Check if the element has the "active" class
  if (myElement.classList.contains("active")) {
    // If it has the class, remove it
    myElement.classList.remove("active");
    toggleButton.classList.remove("hide")
    toggleButton.style.visibility = "visible"
  }
});

// Add an event listener to the button
toggleButton.addEventListener("click", function () {
    myElement.classList.add("active");
    toggleButton.classList.add("hide")
    toggleButton.style.visibility = "hidden"
    // console.log("first 1")
});

// myElementCopy.addEventListener("click", function () {
//   var textElement = document.getElementById("textToCopy");
// console.log("start copy")
//         // Create a temporary input element
//         let tempInput = document.createElement("input");
//         tempInput.value = textElement.textContent;
//         document.body.appendChild(tempInput);

//         // Select the text in the temporary input element
//         tempInput.select();

//         // Copy the selected text to the clipboard
//         document.execCommand("copy");

//         // Remove the temporary input element
//         document.body.removeChild(tempInput);

//         // Display a message to indicate that the text has been copied
//         alert("Text copied to clipboard: " + textElement.textContent);
// });

function copyText() {
  // console.log("start copy")
  // Get the text inside the <p> element by its ID
  var textElement = document.getElementById("textToCopy");

  // Create a new range object and select the text
  var range = document.createRange();
  range.selectNode(textElement);

  // Add the selected text to the clipboard
  var selection = window.getSelection();
  selection.removeAllRanges();
  selection.addRange(range);

  try {
      // Execute the copy command
      document.execCommand("copy");
      alert("Text copied to clipboard: " + textElement.innerText);
  } catch (e) {
      alert("Copy failed. Please try again.");
  } finally {
      // Clear the selection
      selection.removeAllRanges();
  }
}



// sidebar()
// changeProfile()