<?php 
    get_header(); 
    the_post();
    global $post, $woocommerce;
    $bus_meta           = get_post_custom(get_the_id());
    $seat_col           = $bus_meta['wbtm_seat_col'][0];
    $seat_row           = $bus_meta['wbtm_seat_row'][0];
    $next_stops_arr     = get_post_meta(get_the_id(), 'wbtm_bus_next_stops', true);
    $wbtm_bus_bp_stops  = get_post_meta(get_the_id(), 'wbtm_bus_bp_stops', true);
    $seat_col_arr       = explode(",",$seat_col);
    $seat_row_arr       = explode(",",$seat_row);
    $seat_column        = count($seat_col_arr);
    $count              = 1;
    // $fare   = $bus_meta['wbtm_bus_route_fare'][0];

    $start          = isset( $_GET['bus_start_route'] ) ? sanitize_text_field($_GET['bus_start_route']) : '';
    $end            = isset( $_GET['bus_end_route'] ) ? sanitize_text_field($_GET['bus_end_route']) : '';
    $date           = isset( $_GET['j_date'] ) ? sanitize_text_field($_GET['j_date']) : date('Y-m-d');
    $term           = get_the_terms(get_the_id(),'wbtm_bus_cat');
    $price_arr      = get_post_meta(get_the_id(),'wbtm_bus_prices',true);  

if($seat_column==4){
    $seat_style = 2;
}elseif ($seat_column==3) {
    # code...
    $seat_style = 1;
}else{
    $seat_style = 999;
}
    ?>
    <div class="wbtm-content-wrapper">
        <?php do_action( 'woocommerce_before_single_product' ); ?>
        <div class="bus-details">
            <div class="bus-thumbnail">
                <?php the_post_thumbnail('full'); ?>
            </div>
            <div class="bus-details-info">
                <h2><?php the_title(); ?></h2>
                <h3><?php echo $term[0]->name; ?></h3>
                <?php the_content(); ?>
                <p><strong><?php _e('Bus No:','bus-ticket-booking-with-seat-reservation'); ?></strong> <?php echo get_post_meta(get_the_id(),'wbtm_bus_no',true); ?></p>
                <p><strong><?php _e('Total Seat:','bus-ticket-booking-with-seat-reservation'); ?></strong> <?php echo get_post_meta(get_the_id(),'wbtm_total_seat',true); ?> </p>

                <?php  
                if($bus_meta['show_boarding_points'][0]!='yes'){ ?>
                <div class="bus-route-details">
                    <div class="bus-route-list">
                        <h6><?php _e('Boarding Points','bus-ticket-booking-with-seat-reservation'); ?></h6>
                        <ul>
                            <?php
                            $start_stops = get_post_meta(get_the_id(),'wbtm_bus_bp_stops',true);
                            // print_r($start_stops);
                            foreach ($start_stops as $_start_stops) {
                                # code...
                                echo "<li>".$_start_stops['wbtm_bus_bp_stops_name']."</li>";
                                $vatija[] = $_start_stops['wbtm_bus_bp_stops_name'];
                            }
                            ?>                            
                        </ul>
                    </div>
                    <div class="bus-route-list">
                        <h6><?php _e('Dropping Points','bus-ticket-booking-with-seat-reservation'); ?></h6>
                        <ul>
                            <?php
                            $end_stops = get_post_meta(get_the_id(),'wbtm_bus_next_stops',true);
                            // print_r($end_stops);
                            foreach ($end_stops as $_end_stops) {
                                # code...
                                echo "<li>".$_end_stops['wbtm_bus_next_stops_name']."</li>";
                            }
                            ?>                            
                        </ul>                        
                    </div>
                </div>

<?php } ?>


            </div>
        </div>
<div class="bus-single-search-form">
<form action="" method="get">
    <?php 
if(isset($_GET['bus_start_route'])){
    $bus_start = strip_tags($_GET['bus_start_route']);
}else{
    $bus_start = "";
}
if(isset($_GET['bus_end_route'])){
    $bus_end = strip_tags($_GET['bus_end_route']);
}else{
    $bus_end = "";
}
    ?>
    <ul class="search-li">
        <li>
            <label for="boarding_point">
                <?php _e('Boarding Point','bus-ticket-booking-with-seat-reservation'); ?>
                    <select name="bus_start_route" id="boarding_point" required>
                            <option value=""><?php _e('Select Boarding Point','bus-ticket-booking-with-seat-reservation'); ?></option>
                        <?php 
                            foreach ($wbtm_bus_bp_stops as $_start_stops) {
                                # code...
                                ?>
                                <option name="<?php echo $brs = $_start_stops['wbtm_bus_bp_stops_name']; ?>" <?php if($brs==$bus_start){ echo 'selected'; } ?>><?php echo $_start_stops['wbtm_bus_bp_stops_name']; ?></option>
                                <?php
                            }
                        ?>
                    </select>
            </label>            
        </li>
        <li>
            <label for="drp_point">
                <?php _e('Drop Off Point','bus-ticket-booking-with-seat-reservation'); ?>
                    <select name="bus_end_route" id="drp_point" required>
                        <option value=""><?php _e('Select Drop Off Point','bus-ticket-booking-with-seat-reservation'); ?></option>
                        <?php 
                            foreach ($next_stops_arr as $_end_stops) {
                                # code...
                                ?>
                                <option name="<?php echo $brd = $_end_stops['wbtm_bus_next_stops_name']; ?>" <?php if($brd==$bus_end){ echo 'selected'; } ?>><?php echo $_end_stops['wbtm_bus_next_stops_name']; ?></option>
                                <?php
                            }
                        ?>
                    </select>
            </label>              
        </li>
        <li>
            <label for="j_date">
                <?php _e('Select Journey Date','bus-ticket-booking-with-seat-reservation'); ?>
                    <input type="text" id='j_date' name='j_date' class="text" value='<?php echo $date; ?>' required>
            </label>
        </li>
        <li>
        <button type="submit"><?php _e('Search','bus-ticket-booking-with-seat-reservation'); ?></button>
        </li>
    </ul>
    </form>    
</div>
    <?php 
    if( isset( $_GET['j_date'] ) ) { 
$date           = strip_tags($_GET['j_date']);
$the_day        = date('D', strtotime($date));
$od_name        = 'od_'.$the_day;
$od_start_date  = get_post_meta(get_the_id(),'wbtm_od_start',true);  
$od_end_date    = get_post_meta(get_the_id(),'wbtm_od_end',true);
$od_range       = wbtm_check_od_in_range($od_start_date, $od_end_date, $date);
$oday           = get_post_meta(get_the_id(),$od_name,true);     
if($od_range =='no'){
if($oday !='yes'){
        ?>


        <div class="bus-seat-panel">
            <img src="<?php echo plugin_dir_url( __DIR__ ).'css/images/bus-top.png'; ?>">
            <?php 
            $wbtm_numeric_seat_status = get_option('wbtm_numeric_seat');
        if($wbtm_numeric_seat_status){
                    $numeric_seat_status = $wbtm_numeric_seat_status;
                }else{
                     $numeric_seat_status = 'off';
                }
        if($numeric_seat_status=='on'){
            $numeric_seat = get_post_meta(get_the_id(),'wbtm_numeric_total_seat',true);
        }else{
            $numeric_seat = '';
        }
        // echo $numeric_seat;
            if($numeric_seat){
            echo '<ul class="wbtm-numeric-bus-seat">';
            for ($x = 1, $i = 3; $x <= $numeric_seat; $x++) {
                $seat_name          = $x;
                $get_seat_status    = wbtm_get_seat_status($seat_name,$date,get_the_id(),$start);
                 if ($get_seat_status) {
                    $seat_status        = $get_seat_status[0]->status;
                }else{
                    $seat_status =0; 
            }
            ?>
            <li data='<?php echo $x; ?>-<?php echo $i; ?>'>
            <?php if( $seat_status == 1 ) { ?> <span class="booked-seat"><?php echo $x; ?></span>
            <?php } elseif($seat_status==2) { ?><span class="confirmed-seat"><?php echo $x; ?></span>
            <?php } else { ?> <a data-seat='<?php echo $x; ?>' id='seat_<?php echo $x; ?>' data-sclass='Economic' class='seat_blank blank_seat'><?php echo $x; ?></a>
            <?php } ?>
            </li>
            <?php
             $i+=5;
            }
            echo '</ul>';
            }else{
            ?>
            <table class="bus-seats" width="300" border="1" style="width: 211px;border: 0px solid #ddd;">                            
                <?php foreach ( $seat_row_arr as $seat_row ) { ?>
                    <tr class="seat_lists">

                        <?php foreach ( $seat_col_arr as $seat_col ) {

                            $thez               = ($seat_col%$seat_style);
                            $seat_name          = $seat_row.$seat_col;
                             $get_seat_status    = wbtm_get_seat_status($seat_name,$date,get_the_id(),$start);
                            if ($get_seat_status) {

                           $seat_status        = $get_seat_status[0]->status;
                        }else{
                           $seat_status =0; 
                        }



                        ?>                        
                        <td>
                            <?php if( $seat_status == 1 ) { ?> <span class="booked-seat"><?php echo $seat_name; ?></span>
                            <?php } elseif($seat_status==2) { ?><span class="confirmed-seat"><?php echo $seat_name; ?></span>
                            <?php } else { ?> <a data-seat='<?php echo $seat_row.$seat_col; ?>' id='seat_<?php echo $seat_row.$seat_col; ?>' data-sclass='Economic' class='seat_blank blank_seat'><?php echo $seat_row.$seat_col; ?></a>
                            <?php } ?>
                        </td>
                        
                        <?php if($seat_col==$seat_style){ echo "<td class='no-border empty-lane'></td>"; } ?>
                        <?php $count++;} ?>
                    </tr>

                <?php } ?>  
            </table>
        <?php } ?>
        </div>        
        <div class="bus-info-sec">
            <?php 
            $price_arr = get_post_meta(get_the_id(),'wbtm_bus_prices',true);
            $fare = wbtm_get_bus_price($start,$end, $price_arr);
            ?>
            <form action="" method='post'>
                <div class="top-search-section">
                    

                    <div class="leaving-list">
                         <input type="hidden"  name='journey_date' class="text" value='<?php echo $date; ?>'>
                        <input type="hidden" name='start_stops' value="<?php echo $start; ?>" class="hidden">
                        <h6><?php _e('Route','bus-ticket-booking-with-seat-reservation'); ?></h6>
                        <div class="selected_route">
                            <?php printf( '<span>%s <i class="fa fa-long-arrow-right"></i> %s<span>', $start, $end ); ?>
                            <input type='hidden' value='<?php echo $end; ?>' name='end_stops'/> (<?php echo get_woocommerce_currency_symbol(); ?><?php echo wbtm_get_bus_price($start,$end, $price_arr); ?>)
                        </div>
                    </div>
                    
                    <div class="leaving-list">
                        <h6><?php _e('Date','bus-ticket-booking-with-seat-reservation'); ?></h6>
                        <div class="selected_date">
                            <?php printf( '<span>%s</span>', date( 'jS F, Y', strtotime( $date ) ) ); ?>
                        </div>
                    </div>   

                    <div class="leaving-list">
                        <h6><?php _e('Start & Arrival Time','bus-ticket-booking-with-seat-reservation'); ?></h6>
                        <div class="selected_date">
                            <?php  
                                $bus_bp_array = get_post_meta(get_the_id(),'wbtm_bus_bp_stops',true);
                                $bus_dp_array = get_post_meta(get_the_id(),'wbtm_bus_next_stops',true);
                                $bp_time = wbtm_get_bus_start_time($start, $bus_bp_array);
                                $dp_time = wbtm_get_bus_end_time($end, $bus_dp_array);
                                echo date('h:i A', strtotime($bp_time)).' <i class="fa fa-long-arrow-right"></i> '.date('h:i A', strtotime($dp_time));
                            ?>
                        <input type="hidden" value="<?php echo date('h:i A', strtotime($bp_time)); ?>" name="user_start_time" id='user_start_time'>
                        <input type="hidden" name="bus_start_time" value="<?php echo date('h:i A', strtotime($bp_time)); ?>" id='bus_start_time'>                            
                        </div>
                    </div>                                    
                </div>
                <div class="seat-selected-list-fare">
                    <table class="selected-seat-list">
                        <tr class='list_head'>
                            <th><?php _e('Seat No','bus-ticket-booking-with-seat-reservation'); ?></th>
                            <th><?php _e('Fare','bus-ticket-booking-with-seat-reservation'); ?></th>
                            <th><?php _e('Remove','bus-ticket-booking-with-seat-reservation'); ?></th>
                        </tr>
                        <tr>
                            <td align="center"><?php _e('Total','bus-ticket-booking-with-seat-reservation'); ?> <span id='total_seat_booked'></span><input type="hidden" value="" id="tq" name='total_seat' class="number"/></td>
                            
                            <td align="center"><input type="hidden" name="total_fare" value="" id="tfi" class="number"/><span id="totalFare"></span></td><td></td>
                        </tr>
                    </table>
                    <div id="divParent"></div>
                    <input type="hidden" name="bus_id" value="<?php echo get_the_id(); ?>">
                    <button id='bus-booking-btn' type="submit" name="add-to-cart" value="<?php echo esc_attr(get_the_id()); ?>" class="single_add_to_cart_button button alt btn-mep-event-cart"><?php _e('Book Now','bus-ticket-booking-with-seat-reservation'); ?></button>
                </div>
            </form>
        </div>

    <?php } }}?>
</div>
</div>
<script>
jQuery(document).ready(function ($) {

$('#bus-booking-btn').hide();

    $(document).on('remove_selection', function( e, seatNumber ) {

        $( '#selected_list_'    + seatNumber ).remove();
        $( '#seat_'             + seatNumber ).removeClass('seat_booked');

        wbt_calculate_total();
        wbt_update_passenger_form();
    })

    $(document).on('click', '.seat_booked', function () {
        // $( document.body ).trigger( 'remove_selection', [ $(this).data("seat") ] );
    })

    $(document).on('click', '.remove-seat-row', function () {
        $( document.body ).trigger( 'remove_selection', [ $(this).data("seat") ] );
    });

    jQuery('#start_stops').on('change', function () {
        var start_time = jQuery(this).find(':selected').data('start');
        jQuery('#user_start_time').val(start_time);;
    });



    jQuery(".seat_blank").on('click', function () {

        if( $(this).hasClass('seat_booked') ) {
            
            $( document.body ).trigger( 'remove_selection', [ $(this).data("seat") ] );
            return;
        }
        jQuery(this).addClass('seat_booked');

        var seat_name   = jQuery(this).data("seat");
        var seat_class  = jQuery(this).data("sclass");
        var fare        = <?php echo $fare; ?>;
        var foo         = "<tr id='selected_list_" + seat_name + "'><td align=center><input type='hidden' name='seat_name[]' value='" + seat_name + "'/>" + seat_name + "</td><td align=center><input type='hidden' name='bus_fare' value=" + fare + "><?php echo get_woocommerce_currency_symbol(); ?>" + fare + "</td><td align=center><a class='button remove-seat-row' data-seat='" + seat_name + "'>X</a></td></tr>";
        
        jQuery(foo).insertAfter('.list_head');

        var total_fare  = jQuery('.bus_fare').val();
        var rowCount    = jQuery('.selected-seat-list tr').length - 2;
        var totalFare   = (rowCount * fare);

        jQuery('#total_seat_booked').html(rowCount);
        jQuery('#tq').val(rowCount);
        jQuery('#totalFare').html("<?php echo get_woocommerce_currency_symbol(); ?>" + totalFare);
        jQuery('#tfi').val(totalFare);
if(totalFare>0){
    jQuery('#bus-booking-btn').show();

}
// alert(totalFare);
        wbt_update_passenger_form();
    });

    function wbt_calculate_total(){

        var fare        = <?php echo $fare; ?>;
        var rowCount    = jQuery('.selected-seat-list tr').length - 2;
        var totalFare   = (rowCount * fare);

        jQuery('#total_seat_booked').html(rowCount);
        jQuery('#tq').val(rowCount);
        jQuery('#totalFare').html("<?php echo get_woocommerce_currency_symbol(); ?>" + totalFare);
        jQuery('#tfi').val(totalFare);
if(totalFare==0){
    jQuery('#bus-booking-btn').hide();

}
// alert(totalFare);
    }

    function wbt_update_passenger_form(){

        var input       = jQuery('#tq').val() || 0;
        var children    = jQuery('#divParent > div').size() || 0;

        if (input < children) {
            jQuery('#divParent').empty();
            children = 0;
        }

        for (var i = children + 1; i <= input; i++) {

            jQuery('#divParent').append(
                jQuery('<div/>')
                .attr("id", "newDiv" + i)
                .html("<?php do_action('wbtm_reg_fields'); ?>")
            );
        }
    }

    jQuery('#tq').on('change', function () {

    });

});
</script>
<?php get_footer(); ?>