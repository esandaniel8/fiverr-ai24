<?php

add_action('wp_ajax_generate_fiverr_gig', 'generate_fiverr_gig_callback');
add_action('wp_ajax_nopriv_generate_fiverr_gig', 'generate_fiverr_gig_callback');

function generate_fiverr_gig_callback() {
    // Check for MyCred and deduct points
    if (function_exists('mycred_subtract')) {
        // Check user balance
        $user_id = get_current_user_id();
        $balance = mycred_get_users_balance($user_id);
        if ($balance < 10) {
            wp_send_json_error(['message' => 'Insufficient points.']);
        }
        // Deduct points
        mycred_subtract('gig_generation', $user_id, 10, 'Fiverr Gig Generation');
    } else {
        // MyCred is not active, handle as you wish
    }

    // Get the data from the AJAX request
    $gig_titles = isset($_POST['gig_titles']) ? sanitize_textarea_field($_POST['gig_titles']) : '';
    $gig_descriptions = isset($_POST['gig_descriptions']) ? sanitize_textarea_field($_POST['gig_descriptions']) : '';
    $service_names = isset($_POST['service_names']) ? sanitize_textarea_field($_POST['service_names']) : '';

    // Construct the prompt
    $prompt = "
        Analyze the following Fiverr gig samples and generate new, high-conversion content.

        **Sample Gig Titles:**
        $gig_titles

        **Sample Gig Descriptions:**
        $gig_descriptions

        **Sample Service Names:**
        $service_names

        Based on this analysis, generate the following in JSON format:
        - \"profile_description\": A compelling, SEO-rich profile description (max 600 characters).
        - \"gig_title\": A catchy and effective gig title (under 80 characters, no special characters).
        - \"gig_description\": A full, detailed gig description (max 1200 characters).
        - \"faqs\": An array of 5 relevant FAQs, each with a \"question\" and \"answer\".
        - \"tags\": An array of 5 relevant tags.
        - \"pricing_packages\": An object with \"basic\", \"standard\", and \"premium\" packages, each with a \"title\", \"price\", and an array of \"features\".
        - \"scores\": An object with \"seo\", \"attractiveness\", and \"conversion\" scores (0-100).
    ";

    // Make the API call to OpenRouter
    $api_key = 'YOUR_OPENROUTER_API_KEY'; // Replace with your API key
    $response = wp_remote_post('https://openrouter.ai/api/v1/chat/completions', [
        'headers' => [
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $api_key,
        ],
        'body' => json_encode([
            'model' => 'mistralai/mistral-small-latest',
            'messages' => [['role' => 'user', 'content' => $prompt]],
        ]),
        'timeout' => 30,
    ]);

    if (is_wp_error($response)) {
        wp_send_json_error(['message' => 'API request failed: ' . $response->get_error_message()]);
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (isset($data['error'])) {
        wp_send_json_error(['message' => 'API error: ' . $data['error']['message']]);
    }

    $generated_content = json_decode($data['choices'][0]['message']['content'], true);

    // Validate the generated content
    if (strlen($generated_content['gig_title']) > 80) {
        $generated_content['gig_title'] = substr($generated_content['gig_title'], 0, 80);
    }
    if (preg_match('/[^a-zA-Z0-9\s]/', $generated_content['gig_title'])) {
        $generated_content['gig_title'] = preg_replace('/[^a-zA-Z0-9\s]/', '', $generated_content['gig_title']);
    }
    if (strlen($generated_content['profile_description']) > 600) {
        $generated_content['profile_description'] = substr($generated_content['profile_description'], 0, 600);
    }
    if (strlen($generated_content['gig_description']) > 1200) {
        $generated_content['gig_description'] = substr($generated_content['gig_description'], 0, 1200);
    }

    wp_send_json_success($generated_content);
}

function fiverr_gig_tool_scripts() {
    wp_enqueue_style('fiverr-gig-tool-style', get_stylesheet_directory_uri() . '/style.css');
    wp_enqueue_script('fiverr-gig-tool-script', get_stylesheet_directory_uri() . '/script.js', ['jquery'], '1.0.0', true);
    wp_localize_script('fiverr-gig-tool-script', 'ajaxurl', admin_url('admin-ajax.php'));
}
add_action('wp_enqueue_scripts', 'fiverr_gig_tool_scripts');
?>
