//Only alphabets allow validation
function onlyAlphabets(evt) 
{
  var charCode;
  if (window.event)
      charCode = window.event.keyCode;  //for IE
  else
      charCode = evt.which;  //for firefox
  if (charCode == 32) //for &lt;space&gt; symbol
      return true;
  if (charCode > 31 && charCode < 65) //for characters before 'A' in ASCII Table
      return false;
  if (charCode > 90 && charCode < 97) //for characters between 'Z' and 'a' in ASCII Table
      return false;
  if (charCode > 122) //for characters beyond 'z' in ASCII Table
      return false;
  return true;
}

function onlyNumbersAndPlus(evt) 
{
  var charCode;
  if (window.event)
      charCode = window.event.keyCode;   //if IE
  else
      charCode = evt.which; //if firefox
  if (charCode == 43)
      return true;
  if (charCode > 31 && (charCode < 48 || charCode > 57))
      return false;
  return true;
}

//date picker and daterange picker in selected date allow validation
function date_only(evt) 
{
  var theEvent = evt || window.event;
  var key = theEvent.keyCode || theEvent.which ;
  key = String.fromCharCode( key );
  var regex = /[]/;

  if( !regex.test(key) ) 
  {
    theEvent.returnValue = false;
    if(theEvent.preventDefault) theEvent.preventDefault();
  }
} 

function onlyNumbers(evt) 
{
  var charCode;
  if (window.event)
      charCode = window.event.keyCode;   //if IE
  else
      charCode = evt.which; //if firefox
  if (charCode > 31 && (charCode < 48 || charCode > 57))
      return false;
  return true;
  /*
  if (this.value.length == 0 && e.which == 48 )
  {
    return false;
  }
  */
}
function onlyDecimalAllow(evt, obj) 
{
 var charCode = (evt.which) ? evt.which : event.keyCode
            var value = obj.value;
            var dotcontains = value.indexOf(".") != -1;
            if (dotcontains)
                if (charCode == 46) return false;
            if (charCode == 46) return true;
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
}

function onlyAlphaNumeric(evt) 
{
  var charCode;
  if (window.event)
      charCode = window.event.keyCode;  //for IE
  else
      charCode = evt.which;  //for firefox
  if (charCode == 32) //for &lt;space&gt; symbol
      return true;
  if (charCode > 31 && charCode < 48) //for characters before 'A' in ASCII Table
      return false;
  if (charCode > 57 && charCode < 65) //for characters before 'A' in ASCII Table
      return false;
  if (charCode > 90 && charCode < 97) //for characters between 'Z' and 'a' in ASCII Table
      return false;
  if (charCode > 122) //for characters beyond 'z' in ASCII Table
      return false;
  return true;
}

//for float numeric data
function validateFloatKeyPress(el, evt) 
{
    var charCode = (evt.which) ? evt.which : event.keyCode;
    var number = el.value.split('.');
    var number1=number[1];
    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    //just one dot
    if(number.length>1 && charCode == 46){
         return false;
    }
    //get the carat position
    //var caratPos = getSelectionStart(el);
    var dotPos = el.value.indexOf(".");
    
    //if( caratPos > dotPos && dotPos>-1 && (number[1].length > 1)){
      //  return false;
    //}
    return true;
}

//thanks: http://javascript.nwbox.com/cursor_position/
/*function getSelectionStart(o) {

if (o.createTextRange) {
    var r = document.selection.createRange().duplicate()
    r.moveEnd('character', o.value.length)

  } else return o.selectionStart
}*/

 
//image file
    function ValidateFileUpload() {

var fuData = document.getElementById('photo');
var FileUploadPath = fuData.value;


if (FileUploadPath == '') {
    //alert("Please upload an image");
    swal({
          title: "Please upload an image",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
          });

} else {
    var Extension = FileUploadPath.substring(FileUploadPath.lastIndexOf('.') + 1).toLowerCase();



    if (Extension == "gif" || Extension == "png" || Extension == "bmp"
                || Extension == "jpeg" || Extension == "jpg") {

    } 


else {

    swal({
          title: "Image only allows file types of GIF, PNG, JPG, JPEG and BMP.",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
          });
    document.getElementById("photo").value = "";
    }

}
}
//start on change image   
function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
             
            reader.onload = function (e) {
                $('#images')
                    .attr('src', e.target.result);
                    //.width(150)
                    //.height(100);
            };

            reader.readAsDataURL(input.files[0]);
        }
    }
//end on change image 
//End image file

/*
$('input[type=text]').bind("cut copy paste",function(e) 
{
  e.preventDefault();
});
*/

$(document).ready(function()
{
  $("input[name='demo3']").TouchSpin({max: 1000000000,stepinterval: 1,});
  $('#example').DataTable({responsive: true,"order"   :[[0,'DESC'],[1,'DESC']], 

  });
});
