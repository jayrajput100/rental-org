<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-8">
          <h4>Driver Notifications</h4>
        </div>
        <div class="tbl-cell col-lg-4">
          <div class="right">
            <?php 
                                             
                                              if(isset($admin_driver_notification[0]['cnt']) )
                                              {  
                                                if($admin_driver_notification[0]['cnt']!=0)
                                                {
                                                ?>
            <a href="#" data-toggle="modal" onclick="ReadAllNotificationDriver1()">Mark all as read</a>
            <?php 
                                              }
                                           } ?>
            <?php 
           $d_concat='';   
           //mark all as read
           if(isset($admin_driver_notification[0]['all']))
           { 
             foreach ($admin_driver_notification[0]['all'] as $k => $v) 
             {
                          if($k==0)
                        {
                           $d_concat=$v['id'];
                        }
                        else
                        {
                             $d_concat.=','.$v['id'];
                        }
              }
           }
            //completed mark all as read 
         ?>
          </div>
        </div>
      </div>
    </div>
  </header>
  <section class="box-typical box-typical-padding">
    <div class="row">
      <div class="col-lg-12 col-md-12 postList">
        <?php 
        $i=1;
           foreach ($admin_driver_notification as $key => $value)
            { 

              $start_date = new DateTime($value['date']);
              $date=date('Y-m-d H:i:s');
              $since_start = $start_date->diff(new DateTime($date));
              

              if($value['is_read']==0)
              {   
                  
                     
              ?>
        <div class="alert alert-success alert-avatar  alert-dismissible fade in notification" role="alert" id="change_<?php echo $value['id'] ?>">
          <div class="avatar-preview avatar-preview-32"> <img src="<?= base_url() ?><?php echo $value['driver_img_path'] ?>" alt=""> </div>
          <a data-toggle="modal" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')"  > <?php echo $value['description'] ?><br>
          <span class=" text-has-action" data-toggle="tooltip" data-title="<?php echo $value['date'] ?>" data-original-title="" title="">
          <?php  
                                                
             echo  $this->fetchdataview->time_ago($value['date']);
                                        ?>
          </span> </a> <a href="#" data-toggle="modal" class="text-muted pull-right not-mark-as-read-inline notification-profile" id="btn_<?php echo $value['id'] ?>" onclick="particular_read(<?php echo $value['id'] ?>,'driver')" data-placement="left" data-toggle="tooltip" data-title="Mark as Read" data-original-title="" title=""><small><i class="fa fa-circle-thin" aria-hidden="true"></i></small></a> </div>
        <?php 
                 $last_id=$value['id']; 
               }
               else
               { ?>
        <div class="alert alert-grey-darker alert-avatar alert-close alert-dismissible fade in" role="alert" >
          <div class="avatar-preview avatar-preview-32"> <img src="<?= base_url() ?><?php echo $value['driver_img_path'] ?>" alt=""> </div>
          <a data-toggle="modal" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')"  > <?php echo $value['description'] ?><br>
          <span class=" text-has-action" data-toggle="tooltip" data-title="<?php echo $value['date'] ?>" data-original-title="" title="">
          <?php  
                                                
             echo  $this->fetchdataview->time_ago($value['date']);
                                        ?>
          </span> </a> </div>
        <?php
                   $last_id=$value['id']; 
                } 
               $i++;
           }
           ?>
        <input type="hidden" name="mark_read_ids_driver_1" id="mark_read_ids_driver_1" value="<?php echo $d_concat ?>">
        <?php if($last_id) { ?>
        <div class="show_more_main" id="show_more_main<?php echo isset($last_id)?$last_id:''; ?>"> <span id="<?php echo isset($last_id)?$last_id:'' ?>" class="show_more" title="Load more posts">Show more</span> <span class="loding" style="display: none;"><span class="loding_txt">Loading...</span></span> </div>
        <?php } ?>
      </div>
    </div>
  </section>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
$(document).ready(function(){
    $(document).on('click','.show_more',function(){
        var id = $(this).attr('id');
        
        $('.show_more').hide();
        $('.loding').show();
        $.ajax({
            type:'POST',
            url:'<?php echo base_url(); ?>Warduser_cntrl/load_more_ward_user_driver_notification',
            data:'id='+id,
            success:function(html){
                $('#show_more_main'+id).remove();
                $('.postList').append(html);
            }
        });
    });
});
</script> 
