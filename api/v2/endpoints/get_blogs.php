<?php

$response_data = array(
    'api_status' => 400,
);
$offset = (!empty($_POST['offset']) && is_numeric($_POST['offset']) && $_POST['offset'] > 0 ? Wo_Secure($_POST['offset']) : 0);
$limit = (!empty($_POST['limit']) && is_numeric($_POST['limit']) && $_POST['limit'] > 0 && $_POST['limit'] <= 50 ? Wo_Secure($_POST['limit']) : 20);

$required_fields =  array(
                        'blogs',
						'my_blogs',
						'blog_by_category',
						'blog_by_id'
                    );
if (!empty($_POST['type']) && in_array($_POST['type'], $required_fields)) {
	if ($_POST['type'] == 'blogs') {
        $blogs = Wo_GetBlogs(array('limit' => $limit, 'offset' => $offset, 'order_by' => 'DESC'));
		foreach ($blogs as $key => $blog) {
            $blogs['category'] = $wo['page_categories'][$blog['category']];
		}
		$response_data = array(
		                        'api_status' => 200,
		                        'data' => $blogs
		                    );
	}
	else if ($_POST['type'] == 'my_blogs') {
        $blogs = Wo_GetMyBlogs(Wo_Secure($_POST['user_id']), $offset);
		foreach ($blogs as $key => $blog) {
            $blogs['category'] = $wo['page_categories'][$blog['category']];
		}
		$response_data = array(
		                        'api_status' => 200,
		                        'data' => $blogs
		                    );
	}
	else if ($_POST['type'] == 'blog_by_category') {
        $blogs = Wo_GetBlogs(array('category' => Wo_Secure($_POST['category_id']), 'offset' => $offset, 'order_by' => 'DESC'));
		foreach ($blogs as $key => $blog) {
            $blogs['category'] = $wo['page_categories'][$blog['category']];
		}
		$response_data = array(
		                        'api_status' => 200,
		                        'data' => $blogs
		                    );
	}
	else if ($_POST['type'] == 'blog_by_id') {
        $blogs = Wo_GetBlogs(array('id' => Wo_Secure($_POST['blog_id'])));
		foreach ($blogs as $key => $blog) {
            $blogs['category'] = $wo['page_categories'][$blog['category']];
		}
		$response_data = array(
		                        'api_status' => 200,
		                        'data' => $blogs
		                    );
	}
}
else{
    $error_code    = 4;
    $error_message = 'type can not be empty';
}
