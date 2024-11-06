
/*advanced wordpress search*/
function custom_advanced_search($query) {


	$is_main_site = !is_admin();
    $is_search = $query->is_search;

	$is_main_query = $query->is_main_query();
    
    if ($is_main_site && $is_search && $is_main_query) {
        
      
        $search_type = isset($_GET['s']) ? $_GET['s'] : '';
        if ($search_type === 'adv') {
            
            
            $meta_search_conditions = array();
            
            
            if (!empty($_GET['title'])) {
               
                $safe_title = sanitize_text_field($_GET['title']);
                $query->set('title', $safe_title);
            }
            
          
            if (!empty($_GET['author'])) {
                
                $safe_author = sanitize_text_field($_GET['author']);
                $query->set('author_name', $safe_author);
            }
            
           
            foreach ($_GET as $parameter_name => $parameter_value) {
                
                $is_meta_search = strpos($parameter_name, '_meta_') === 0;
                
                if ($is_meta_search && !empty($parameter_value)) {
                    
                    $field_name = substr($parameter_name, 6);
                    
                   
                    $safe_value = sanitize_text_field($parameter_value);
                    
                  
                    $meta_search_conditions[] = array(
                        'key' => $field_name,
                        'value' => $safe_value,
                        'compare' => 'LIKE'
                    );
                }
            }
            
            
            if (!empty($meta_search_conditions)) {
                $query->set('meta_query', array(
                    'relation' => 'AND',  
                    $meta_search_conditions
                ));
            }
        }
    }
}


add_action('pre_get_posts', 'custom_advanced_search');