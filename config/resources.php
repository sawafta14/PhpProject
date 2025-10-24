<?php
return [
  // ========= Settings =========
  'settings' => [
    'title' => 'Settings',
    'singular' => 'Setting',
    'table' => 'settings',
    'pk' => 'id',
    'order' => 'id DESC',
    'list' => ['id','key','value'],
    'fields' => [
      'key'   => ['label'=>'Key','type'=>'text'],
      'value' => ['label'=>'Value','type'=>'textarea'],
    ],
  ],

  // ========= Media =========
  'media' => [
    'title' => 'Media',
    'singular' => 'Media Item',
    'table' => 'media',
    'pk' => 'id',
    'order' => 'id DESC',
    'list' => ['id','file_name','file_path','mime_type','created_at'],
    'fields' => [
      'file_name' => ['label'=>'File Name','type'=>'text'],
      'file_path' => ['label'=>'File Path','type'=>'text'],
      'mime_type' => ['label'=>'MIME Type','type'=>'text'],
      'created_at'=> ['label'=>'Created At','type'=>'text','auto'=>true],
    ],
  ],

  // ========= Menu Items =========
  'menu_items' => [
    'title' => 'Menu Items',
    'singular' => 'Menu Item',
    'table' => 'menu_items',
    'pk' => 'id',
    'order' => 'menu_key, sort_order, id',
    'list' => ['id','menu_key','title','url','parent_id','sort_order','is_active'],
    'fields' => [
      'menu_key'   => ['label'=>'Menu','type'=>'select','options'=>['header'=>'header','footer'=>'footer']],
      'parent_id'  => ['label'=>'Parent (Optional)','type'=>'text'],
      'title'      => ['label'=>'Title','type'=>'text'],
      'url'        => ['label'=>'URL','type'=>'text'],
      'sort_order' => ['label'=>'Order','type'=>'text'],
      'is_active'  => ['label'=>'Active?','type'=>'bool'],
    ],
  ],

  // ========= Pages =========
  'pages' => [
    'title' => 'Pages',
    'singular' => 'Page',
    'table' => 'pages',
    'pk' => 'id',
    'order' => 'id DESC',
    'list' => ['id','slug','title','is_published','updated_at'],
    'fields' => [
      'slug'         => ['label'=>'Slug','type'=>'text'],
      'title'        => ['label'=>'Title','type'=>'text'],
      'content'      => ['label'=>'Content','type'=>'textarea'],
      'hero_image_id'=> ['label'=>'Hero Image (ID)','type'=>'text'],
      'is_published' => ['label'=>'Published?','type'=>'bool'],
      'updated_at'   => ['label'=>'Last Updated','type'=>'text','auto'=>true],
    ],
  ],

  // ========= Hero Slides =========
  'hero_slides' => [
    'title' => 'Hero Slides',
    'singular' => 'Slide',
    'table' => 'hero_slides',
    'pk' => 'id',
    'order' => 'sort_order, id',
    'list' => ['id','headline','cta_text','cta_url','image_id','sort_order','is_active'],
    'fields' => [
      'headline'  => ['label'=>'Headline','type'=>'text'],
      'subtext'   => ['label'=>'Subtext','type'=>'text'],
      'cta_text'  => ['label'=>'Button Text','type'=>'text'],
      'cta_url'   => ['label'=>'Button URL','type'=>'text'],
      'image_id'  => ['label'=>'Image (ID)','type'=>'text'],
      'sort_order'=> ['label'=>'Order','type'=>'text'],
      'is_active' => ['label'=>'Active?','type'=>'bool'],
    ],
  ],

  // ========= Categories =========
  'categories' => [
    'title' => 'Categories',
    'singular' => 'Category',
    'table' => 'categories',
    'pk' => 'id',
    'order' => 'id DESC',
    'list' => ['id','name','slug','type','parent_id'],
    'fields' => [
      'name'      => ['label'=>'Name','type'=>'text'],
      'slug'      => ['label'=>'Slug','type'=>'text'],
      'type'      => ['label'=>'Type','type'=>'select','options'=>['news'=>'news','service'=>'service']],
      'parent_id' => ['label'=>'Parent (Optional)','type'=>'text'],
    ],
  ],

  // ========= Services =========
  'services' => [
    'title' => 'Services',
    'singular' => 'Service',
    'table' => 'services',
    'pk' => 'id',
    'order' => 'id DESC',
    'list' => ['id','title','slug','is_published','created_at'],
    'fields' => [
      'title'        => ['label'=>'Title','type'=>'text'],
      'slug'         => ['label'=>'Slug','type'=>'text'],
      'summary'      => ['label'=>'Summary','type'=>'text'],
      'content'      => ['label'=>'Content','type'=>'textarea'],
      'icon'         => ['label'=>'Icon','type'=>'text'],
      'image_id'     => ['label'=>'Image (ID)','type'=>'text'],
      'category_id'  => ['label'=>'Category (ID)','type'=>'text'],
      'is_published' => ['label'=>'Published?','type'=>'bool'],
      'created_at'   => ['label'=>'Created At','type'=>'text','auto'=>true],
      'updated_at'   => ['label'=>'Updated At','type'=>'text','auto'=>true],
    ],
  ],

  // ========= Server Plans =========
  'server_plans' => [
    'title' => 'Server Plans',
    'singular' => 'Plan',
    'table' => 'server_plans',
    'pk' => 'id',
    'order' => 'is_featured DESC, id DESC',
    'list' => ['id','name','slug','price','period','is_active','is_featured'],
    'fields' => [
      'name'        => ['label'=>'Name','type'=>'text'],
      'slug'        => ['label'=>'Slug','type'=>'text'],
      'price'       => ['label'=>'Price','type'=>'text'],
      'period'      => ['label'=>'Period','type'=>'select','options'=>['monthly'=>'monthly','yearly'=>'yearly']],
      'cpu'         => ['label'=>'CPU','type'=>'text'],
      'ram'         => ['label'=>'RAM','type'=>'text'],
      'storage'     => ['label'=>'Storage','type'=>'text'],
      'bandwidth'   => ['label'=>'Bandwidth','type'=>'text'],
      'features'    => ['label'=>'Extra Features','type'=>'textarea'],
      'is_featured' => ['label'=>'Featured?','type'=>'bool'],
      'is_active'   => ['label'=>'Active?','type'=>'bool'],
    ],
  ],

  // ========= News =========
  'news_posts' => [
    'title' => 'News Posts',
    'singular' => 'News',
    'table' => 'news_posts',
    'pk' => 'id',
    'order' => 'id DESC',
    'list' => ['id','title','slug','is_published','published_at'],
    'fields' => [
      'title'        => ['label'=>'Title','type'=>'text'],
      'slug'         => ['label'=>'Slug','type'=>'text'],
      'summary'      => ['label'=>'Summary','type'=>'text'],
      'body'         => ['label'=>'Body','type'=>'textarea'],
      'cover_image_id'=>['label'=>'Cover Image (ID)','type'=>'text'],
      'author_id'    => ['label'=>'Author (ID)','type'=>'text'],
      'published_at' => ['label'=>'Published At','type'=>'text'],
      'is_published' => ['label'=>'Published?','type'=>'bool'],
      'created_at'   => ['label'=>'Created At','type'=>'text','auto'=>true],
      'updated_at'   => ['label'=>'Updated At','type'=>'text','auto'=>true],
    ],
  ],

  // ========= Contact Messages =========
  'contact_messages' => [
    'title' => 'Contact Messages',
    'singular' => 'Message',
    'table' => 'contact_messages',
    'pk' => 'id',
    'order' => 'id DESC',
    'list' => ['id','full_name','email','subject','is_read','created_at'],
    'fields' => [
      'full_name' => ['label'=>'Full Name','type'=>'text'],
      'email'     => ['label'=>'Email','type'=>'text'],
      'subject'   => ['label'=>'Subject','type'=>'text'],
      'message'   => ['label'=>'Message','type'=>'textarea'],
      'is_read'   => ['label'=>'Read?','type'=>'bool'],
      'created_at'=> ['label'=>'Created At','type'=>'text','auto'=>true],
    ],
  ],

  // ========= Roles =========
  'roles' => [
    'title' => 'Roles',
    'singular' => 'Role',
    'table' => 'roles',
    'pk' => 'id',
    'order' => 'id DESC',
    'list' => ['id','name','label'],
    'fields' => [
      'name'  => ['label'=>'Name (system)','type'=>'text'],
      'label' => ['label'=>'Description','type'=>'text'],
    ],
  ],

  // ========= Users =========
  'users' => [
    'title' => 'Users',
    'singular' => 'User',
    'table' => 'users',
    'pk' => 'id',
    'order' => 'id DESC',
    'list' => ['id','full_name','email','is_active','created_at'],
    'fields' => [
      'full_name'     => ['label'=>'Full Name','type'=>'text'],
      'email'         => ['label'=>'Email','type'=>'text'],
      'password_hash' => ['label'=>'Password Hash','type'=>'text'],
      'is_active'     => ['label'=>'Active?','type'=>'bool'],
      'created_at'    => ['label'=>'Created At','type'=>'text','auto'=>true],
    ],
  ],

  // ========= User Roles (Composite PK) =========
  'user_roles' => [
    'title' => 'User Roles',
    'singular' => 'Permission',
    'table' => 'user_roles',
    'pk' => ['user_id','role_id'],
    'order' => 'user_id, role_id',
    'list' => ['user_id','role_id'],
    'fields' => [
      'user_id' => ['label'=>'User ID','type'=>'text'],
      'role_id' => ['label'=>'Role ID','type'=>'text'],
    ],
  ],

  // ========= Post Categories (Composite PK) =========
  'post_categories' => [
    'title' => 'Post Categories',
    'singular' => 'Post/Category Relation',
    'table' => 'post_categories',
    'pk' => ['post_id','category_id'],
    'order' => 'post_id, category_id',
    'list' => ['post_id','category_id'],
    'fields' => [
      'post_id'     => ['label'=>'Post ID','type'=>'text'],
      'category_id' => ['label'=>'Category ID','type'=>'text'],
    ],
  ],
];
