$(document).ready(function () {
    $("#registrationForm").on("submit", function (event) {
      const id = $("#id").val();
      const username = $("#username").val();
      const email = $("#email").val();
    
      const phoneno = $("#phoneno").val();
      const dob = $("#dob").val();
      const gender = $("#gender").val();
      const address=$("#address").val();
  
      if (username === "" || email === "" || phoneno === "" ||id==="" || gender === "" ||address === ""||dob === "") {
        alert("Please fill out all required fields.");
        event.preventDefault();
      }
    });
  });
  