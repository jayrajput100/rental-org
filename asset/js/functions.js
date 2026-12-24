jQuery(document).ready(function()
{
	/* When click on change profile pic */	
	jQuery('#change-profile-pic').on('click', function(e){
        jQuery('#profile_pic_modal').modal({show:true});   
        $('#profile-pic').val('');
        var hdn_x1_axis=$("#hdn-x1-axis").val();
		if(hdn_x1_axis)
		{
			$("#save_crop").hide();
		}  
    });	
	jQuery('#profile-pic').on('change', function()	
	{

		jQuery("#preview-profile-pic").html('');
		//$('#profile-pic').val('');
		jQuery("#preview-profile-pic").html('Uploading....');
        $("#save_crop").show();
		jQuery("#cropimage").ajaxForm(
		{
		target: '#preview-profile-pic',
		success:    function() 
		{ 
				var image=$("#photo");
				jQuery(image).imgAreaSelect({
				handles: true,	
				//parent: $('.modal-content'),
				
				x1:'30',
				y1:'50',
				x2:'100',
				y2:'100',	
				imageHeight: image[0].naturalHeight,
                imageWidth: image[0].naturalWidth,
				onSelectEnd: getSizes,
                aspectRatio: '1:1'
				//handles: true, parent: "cropimage",   aspectRatio: '4:3'

			});
			jQuery('#image_name').val(jQuery('#photo').attr('file-name'));
			}
		}).submit();

	});
	/* handle functionality when click crop button  */
	
    /* Function to get images size */
    function getSizes(img, obj)
    {
        var x_axis = obj.x1;
        var x2_axis = obj.x2;
        var y_axis = obj.y1;
        var y2_axis = obj.y2;
        var thumb_width = obj.width;
        var thumb_height = obj.height;
         
        if(thumb_width > 0) {
			jQuery('#hdn-x1-axis').val(x_axis);
			jQuery('#hdn-y1-axis').val(y_axis);
			jQuery('#hdn-x2-axis').val(x2_axis);
			jQuery('#hdn-y2-axis').val(y2_axis);
			jQuery('#hdn-thumb-width').val(thumb_width);
			jQuery('#hdn-thumb-height').val(thumb_height);
        } else {
            alert("Please select portion..!");
		}
    }
   
});