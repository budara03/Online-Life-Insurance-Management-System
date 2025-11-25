window.alert("Fill up this form");

function form()
{
    var firstname = document.getElementById('firstname').value;
    var lastname = document.getElementById('lastname').value;
    var number= document.getElementById('number').value;
    var relationship = document.getElementById('relationship').value;
    var fname= document.getElementById('fname').value;
    var lname= document.getElementById('lname').value;
    var nic= document.getElementById('nic').value;
    var address= document.getElementById('address').value;
    var no= document.getElementById('no').value;
    var email= document.getElementById('email').value;   


if(firstname === "" || lastname === "" || number === "" || relationship === "" || fname === "" || lname === "" || nic === "" || address === "" || no === "" || email )
    {
        window.alert("Please fill all required fields");
    }
else if(nic != 10)
    {
        window.alert("Please check your NIC number");
    }
else
    {
        window.alert("Successfully Submitted");
    }
}            