<?php
/*----------------------------------------------------------*/
/* 管理画面：カスタム投稿タイプ登録・ラベル変更 */
/*----------------------------------------------------------*/
add_action('init', function () {
  add_theme_support('post-thumbnails');

  // メディア投稿
  register_post_type('media_post', [
    'label' => 'メディア投稿',
    'public' => true,
    'menu_position' => 6,
    'menu_icon' => 'dashicons-admin-post',
    'supports' => ['thumbnail', 'title', 'editor'],
    'has_archive' => true,
    'show_in_rest' => true,
    'rewrite' => ['slug' => 'insights'],
  ]);

  // R&Dメディア投稿
  register_post_type('rd_media_post', [
    'label' => 'R&Dメディア投稿',
    'public' => true,
    'menu_position' => 7,
    'menu_icon' => 'dashicons-admin-post',
    'supports' => ['thumbnail', 'title', 'editor'],
    'has_archive' => true,
    'show_in_rest' => true,
    'rewrite' => ['slug' => 'rd/insights'],
  ]);

  // Case投稿（事例）
  register_post_type('case_post', [
    'label' => 'Case投稿',
    'public' => true,
    'menu_position' => 8,
    'menu_icon' => 'dashicons-admin-post',
    'supports' => ['thumbnail', 'title', 'editor'],
    'has_archive' => true,
    'show_in_rest' => true,
    'rewrite' => ['slug' => 'case'],
  ]);

  // Case投稿専用カテゴリ（1次・2次・3次）
  // URLは /case/{1次}/{2次}/{3次}/{投稿スラッグ}/ 。2次・3次は1次ごとに同じスラッグ（bootup など）を使うため、
  // 1つの階層カテゴリーにすると「スラッグ重複不可」の制約でスラッグに連番が付いてしまう。そのため1次・2次・3次を別のタクソノミーにしている
  // 内部名：1次 = case_sector（セクター）、2次 = case_function（機能・領域）、3次 = case_service（サービス）
  // ※ 登録順（1次→2次→3次）は taxonomy-case_sector.php が選ばれる条件になるので変えないこと
  // 1次カテゴリー（セクター）：startup / corporate / individual
  register_taxonomy('case_sector', 'case_post', [
    'label' => 'Case 1次カテゴリー',
    'hierarchical' => true,
    'show_in_rest' => true,
    'show_in_quick_edit' => false, // 1次・3次の組み合わせを崩さないよう、一覧のクイック編集・一括編集では変更させない（投稿画面で変更する）
    'rewrite' => ['slug' => 'case'],
  ]);

  // 2次カテゴリー（機能・領域）：growth-capital / experience-design / advanced-tech / people-architect / integrate-systems
  // 2次の一覧ページは持たない。/case/{1次}/{2次}/ は /case/{1次}/ へリダイレクトする（custom_case_rewrite() と template_redirect）
  register_taxonomy('case_function', 'case_post', [
    'label' => 'Case 2次カテゴリー（機能・領域）',
    'hierarchical' => true,
    'show_in_rest' => true,
    'rewrite' => false,
  ]);

  // 3次カテゴリー（サービス）：bootup / bootup-listingon / beyond-borders / pennyshot-club
  // 3次の一覧ページは持たない。/case/{1次}/{3次}/ は /case/{1次}/ へリダイレクトする（記事URLは /case/{1次}/{3次}/{投稿名}/）
  register_taxonomy('case_service', 'case_post', [
    'label' => 'Case 3次カテゴリー（サービス）',
    'hierarchical' => true,
    'show_in_rest' => true,
    'show_in_quick_edit' => false, // 1次・3次の組み合わせを崩さないよう、一覧のクイック編集・一括編集では変更させない（投稿画面で変更する）
    'rewrite' => false,
  ]);

  // パートナー：記事ページの情報欄（アイキャッチの下）に表示する。1つの記事に複数入力できる（タグと同じ入力欄）
  // パートナーごとの一覧ページ・URLは持たない（管理画面での入力・管理のみ）
  register_taxonomy('case_partner', 'case_post', [
    'label' => 'Case パートナー',
    'hierarchical' => false,
    'public' => false,             // サイト側にページを作らない（サイトマップにも出さない）
    'show_ui' => true,             // 管理画面の「Case投稿 → Case パートナー」で一覧・修正できるようにする
    'show_in_rest' => true,        // 投稿画面（ブロックエディター）に入力欄を出す
    'show_in_quick_edit' => true,
    'query_var' => false,
    'rewrite' => false,
  ]);

  // メディア投稿専用カテゴリ
  register_taxonomy('media_category', 'media_post', [
    'label' => 'メディアカテゴリー',
    'hierarchical' => true,
    'show_in_rest' => true,
    'rewrite' => ['slug' => 'insights'],
  ]);

  // R&Dメディア投稿専用カテゴリ
  register_taxonomy('rd_media_category', 'rd_media_post', [
    'label' => 'R&Dメディアカテゴリー',
    'hierarchical' => true,
    'show_in_rest' => true,
    'rewrite' => ['slug' => 'rd/insights'],
  ]);

  // お知らせラベル変更
  global $wp_post_types;
  if (isset($wp_post_types['post'])) {
    $wp_post_types['post']->labels->name = 'お知らせ投稿';
    $wp_post_types['post']->labels->singular_name = 'お知らせ投稿';
    $wp_post_types['post']->labels->add_new = '新規追加';
    $wp_post_types['post']->labels->add_new_item = '新規お知らせ追加';
    $wp_post_types['post']->labels->edit_item = 'お知らせを編集';
    $wp_post_types['post']->labels->all_items = 'お知らせ一覧';
  }
});


/*----------------------------------------------------------*/
/* 管理画面：投稿メニューを「お知らせ投稿」に変更 */
/*----------------------------------------------------------*/
add_action('admin_menu', function () {
  global $menu, $submenu;
  $menu[5][0] = 'お知らせ投稿';
  $submenu['edit.php'][5][0] = 'お知らせ投稿一覧';
  $submenu['edit.php'][10][0] = '新規お知らせ追加';
});


/*----------------------------------------------------------*/
/* 管理画面：メディア投稿一覧にカテゴリ・サムネイル・スラッグパス列を追加 */
/*----------------------------------------------------------*/
add_filter('manage_media_post_posts_columns', function($columns) {
  $new_columns = array();
  foreach ($columns as $key => $value) {
    $new_columns[$key] = $value;
    if ($key === 'cb') {
      $new_columns['thumbnail'] = 'サムネイル';
    }
    if ($key === 'title') {
      $new_columns['slug_path'] = 'スラッグパス';
      $new_columns['media_category'] = 'カテゴリー';
    }
  }
  return $new_columns;
});

add_action('manage_media_post_posts_custom_column', function($column, $post_id) {
  if ($column === 'thumbnail') {
    $thumbnail = get_the_post_thumbnail($post_id, [60, 60]);
    echo $thumbnail ? $thumbnail : '—';
  }
  if ($column === 'slug_path') {
    $terms = get_the_terms($post_id, 'media_category');
    $post  = get_post($post_id);
    if (!empty($terms) && !is_wp_error($terms) && $post) {
      echo '/insights/' . $terms[0]->slug . '/' . $post->post_name . '/';
    } else {
      echo '—';
    }
  }
  if ($column === 'media_category') {
    $terms = get_the_terms($post_id, 'media_category');
    if (!empty($terms) && !is_wp_error($terms)) {
      $term_names = array_map(function($term) {
        return $term->name;
      }, $terms);
      echo implode(', ', $term_names);
    } else {
      echo '—';
    }
  }
}, 10, 2);


/*----------------------------------------------------------*/
/* 管理画面：R&Dメディア投稿一覧にカテゴリ・サムネイル・スラッグパス列を追加 */
/*----------------------------------------------------------*/
add_filter('manage_rd_media_post_posts_columns', function($columns) {
  $new_columns = array();
  foreach ($columns as $key => $value) {
    $new_columns[$key] = $value;
    if ($key === 'cb') {
      $new_columns['thumbnail'] = 'サムネイル';
    }
    if ($key === 'title') {
      $new_columns['slug_path'] = 'スラッグパス';
      $new_columns['rd_media_category'] = 'カテゴリー';
    }
  }
  return $new_columns;
});

add_action('manage_rd_media_post_posts_custom_column', function($column, $post_id) {
  if ($column === 'thumbnail') {
    $thumbnail = get_the_post_thumbnail($post_id, [60, 60]);
    echo $thumbnail ? $thumbnail : '—';
  }
  if ($column === 'slug_path') {
    $terms = get_the_terms($post_id, 'rd_media_category');
    $post  = get_post($post_id);
    if (!empty($terms) && !is_wp_error($terms) && $post) {
      echo '/rd/insights/' . $terms[0]->slug . '/' . $post->post_name . '/';
    } else {
      echo '—';
    }
  }
  if ($column === 'rd_media_category') {
    $terms = get_the_terms($post_id, 'rd_media_category');
    if (!empty($terms) && !is_wp_error($terms)) {
      $term_names = array_map(function($term) {
        return $term->name;
      }, $terms);
      echo implode(', ', $term_names);
    } else {
      echo '—';
    }
  }
}, 10, 2);


/*----------------------------------------------------------*/
/* 管理画面：Case投稿一覧にカテゴリ・サムネイル・スラッグパス列を追加 */
/*----------------------------------------------------------*/
add_filter('manage_case_post_posts_columns', function($columns) {
  $new_columns = array();
  foreach ($columns as $key => $value) {
    $new_columns[$key] = $value;
    if ($key === 'cb') {
      $new_columns['thumbnail'] = 'サムネイル';
    }
    if ($key === 'title') {
      // カテゴリー列は記事URL（/case/{1次}/{3次}/投稿名/）に使う 1次・3次を先に並べる
      $new_columns['slug_path'] = 'スラッグパス';
      $new_columns['case_sector'] = '1次カテゴリー';
      $new_columns['case_service'] = '3次カテゴリー（サービス）';
      $new_columns['case_function'] = '2次カテゴリー（機能・領域）';
    }
  }
  return $new_columns;
});

add_action('manage_case_post_posts_custom_column', function($column, $post_id) {
  if ($column === 'thumbnail') {
    $thumbnail = get_the_post_thumbnail($post_id, [60, 60]);
    echo $thumbnail ? $thumbnail : '—';
  }
  if ($column === 'slug_path') {
    $terms = get_case_post_url_terms($post_id);
    $post  = get_post($post_id);
    if (!empty($terms) && $post) {
      echo esc_html(get_case_term_path($terms) . $post->post_name . '/');
    } else {
      // 1次・3次がそろっていないと /case/ 配下のURLにならない（post_type_link のフィルター参照）
      echo '—（1次・3次カテゴリーを設定してください）';
    }
  }
  if (in_array($column, array('case_sector', 'case_function', 'case_service'), true)) {
    $terms = get_the_terms($post_id, $column);
    if (!empty($terms) && !is_wp_error($terms)) {
      $term_names = array_map(function($term) {
        return $term->name;
      }, $terms);
      echo esc_html(implode(', ', $term_names));
    } else {
      echo '—';
    }
  }
}, 10, 2);


/*----------------------------------------------------------*/
/* ニュース一覧ページ　URL変更 */
/*----------------------------------------------------------*/
// 標準投稿に /news/ のアーカイブを追加
function post_has_archive($args, $post_type)
{
  if ('post' == $post_type) {
    $args['rewrite'] = ['slug' => 'news'];
    $args['has_archive'] = 'news';
  }
  return $args;
}
add_filter('register_post_type_args', 'post_has_archive', 10, 2);

// /news/ を明示的に投稿アーカイブとして登録
function custom_news_rewrite()
{
  add_rewrite_rule(
    '^news/?$',
    'index.php?post_type=post',
  );

  // /news/カテゴリ/ のカテゴリアーカイブ
  add_rewrite_rule(
    '^news/([^/]+)/?$',
    'index.php?category_name=$matches[1]',
    'top'
  );

  // /news/カテゴリ/投稿名/ のリライトルール
  add_rewrite_rule(
    '^news/([^/]+)/([^/]+)/?$',
    'index.php?name=$matches[2]',
    'top'
  );

  // /insights/カテゴリスラッグ/投稿スラッグ/ → 個別記事
  add_rewrite_rule(
    '^insights/([^/]+)/([^/]+)/?$',
    'index.php?post_type=media_post&name=$matches[2]',
    'top'
  );

  // /insights/カテゴリスラッグ/ → カテゴリアーカイブ
  add_rewrite_rule(
    '^insights/([^/]+)/?$',
    'index.php?media_category=$matches[1]',
    'top'
  );

  // /rd/insights/カテゴリスラッグ/投稿スラッグ/ → R&Dメディア個別記事
  add_rewrite_rule(
    '^rd/insights/([^/]+)/([^/]+)/?$',
    'index.php?post_type=rd_media_post&name=$matches[2]',
    'top'
  );

  // /rd/insights/カテゴリスラッグ/ → R&Dメディアカテゴリアーカイブ
  add_rewrite_rule(
    '^rd/insights/([^/]+)/?$',
    'index.php?rd_media_category=$matches[1]',
    'top'
  );
}

add_action('init', 'custom_news_rewrite');

// Case投稿のリライトルール
// /case/ 配下は階層の数（1〜3）だけでページの種類を判定するため、ページ送り（/page/2/）のルールを先に登録する
// （先に登録しないと /case/page/2/ が「1次=page・2次=2」の一覧として扱われてしまう）
function custom_case_rewrite()
{
  // ページ送り：/case/page/2/、/case/{1次}/page/2/
  add_rewrite_rule(
    '^case/page/([0-9]+)/?$',
    'index.php?post_type=case_post&paged=$matches[1]',
    'top'
  );
  add_rewrite_rule(
    '^case/([^/]+)/page/([0-9]+)/?$',
    'index.php?case_sector=$matches[1]&paged=$matches[2]',
    'top'
  );

  // /case/{1次}/{3次}/{投稿スラッグ}/ → Case個別記事
  add_rewrite_rule(
    '^case/([^/]+)/([^/]+)/([^/]+)/?$',
    'index.php?post_type=case_post&name=$matches[3]',
    'top'
  );

  // /case/{1次}/{2次}/、/case/{1次}/{3次}/ → 1次の一覧（/case/{1次}/）へリダイレクト（リダイレクト処理は template_redirect）
  // 2次・3次の一覧ページは持たない（サイト内のリンクもない）。URLを直接入力されたときのためのルール
  // ※ 2階層目は2次・3次のどちらのスラッグも受け取るが、受け渡し用の変数として case_function を使っている
  add_rewrite_rule(
    '^case/([^/]+)/([^/]+)/?$',
    'index.php?case_sector=$matches[1]&case_function=$matches[2]',
    'top'
  );

  // /case/{1次}/ → 1次カテゴリ一覧
  add_rewrite_rule(
    '^case/([^/]+)/?$',
    'index.php?case_sector=$matches[1]',
    'top'
  );
}
add_action('init', 'custom_case_rewrite');

// 投稿URLの生成を /news/カテゴリ/投稿名/ に変更
add_filter('post_link', function ($url, $post) {
  if ($post->post_type !== 'post') return $url;
  $categories = get_the_category($post->ID);
  if (empty($categories)) return $url;
  $cat_slug = $categories[0]->slug;
  return home_url('/news/' . $cat_slug . '/' . $post->post_name . '/');
}, 10, 2);


// media_postのURLを /insights/カテゴリ/投稿名/ に変更
add_filter('post_type_link', function ($url, $post) {
  if ($post->post_type !== 'media_post') return $url;
  $terms = get_the_terms($post->ID, 'media_category');
  if (empty($terms) || is_wp_error($terms)) return $url;
  $term_slug = $terms[0]->slug;
  return home_url('/insights/' . $term_slug . '/' . $post->post_name . '/');
}, 10, 2);

// rd_media_postのURLを /rd/insights/カテゴリ/投稿名/ に変更
add_filter('post_type_link', function ($url, $post) {
  if ($post->post_type !== 'rd_media_post') return $url;
  $terms = get_the_terms($post->ID, 'rd_media_category');
  if (empty($terms) || is_wp_error($terms)) return $url;
  $term_slug = $terms[0]->slug;
  return home_url('/rd/insights/' . $term_slug . '/' . $post->post_name . '/');
}, 10, 2);

// case_postのURLを /case/{1次}/{3次}/投稿名/ に変更（2次はURLに含めない）
// 1次・3次のどちらかが未設定の場合は、/case/ 配下のルール（階層の数で判定）と重ならないよう ?post_type=case_post&p=ID のURLにする
// $leavename が true のとき（投稿編集画面のパーマリンク欄）は、スラッグ部分を %case_post% のまま返す。
// こうしないと編集画面でスラッグが編集できない（WordPressは %case_post% の部分を「編集できるスラッグ」として扱うため）
add_filter('post_type_link', function ($url, $post, $leavename) {
  if ($post->post_type !== 'case_post') return $url;
  $terms = get_case_post_url_terms($post->ID);
  // 編集画面で1次・3次が未保存のときは、WordPress標準の /case/%case_post%/ をそのまま返す
  // （目印の %case_post% が入っているので、カテゴリーを保存する前でもスラッグを編集できる）
  if ($leavename && empty($terms)) return $url;
  $slug  = $leavename ? '%case_post%' : $post->post_name;
  // 未公開の記事はスラッグが空のことがある（公開時に決まる）
  if (empty($terms) || $slug === '') {
    return add_query_arg(array('post_type' => 'case_post', 'p' => $post->ID), home_url('/'));
  }
  return home_url(get_case_term_path($terms) . $slug . '/');
}, 10, 3);


/*----------------------------------------------------------*/
/* Case投稿：カテゴリーの取得・URL生成 */
/*----------------------------------------------------------*/
// Case投稿のカテゴリー（1次→2次→3次）のタクソノミー名
function get_case_taxonomies()
{
  return array('case_sector', 'case_function', 'case_service');
}

// 投稿に設定された 1次・2次・3次カテゴリーを上の階層から順に取得（各階層とも最初の1つ）
// 戻り値：array('case_sector' => WP_Term, 'case_function' => WP_Term, 'case_service' => WP_Term)
// 上の階層が未設定の場合、それより下の階層は取得しない（URLのパスを作れないため）
function get_case_post_terms($post_id)
{
  $result = array();
  foreach (get_case_taxonomies() as $taxonomy) {
    $terms = get_the_terms($post_id, $taxonomy);
    if (empty($terms) || is_wp_error($terms)) break;
    $result[$taxonomy] = $terms[0];
  }
  return $result;
}

// 記事URL（/case/{1次}/{3次}/投稿名/）に使うカテゴリーを取得（各カテゴリーとも最初の1つ）
// 戻り値：array('case_sector' => WP_Term, 'case_service' => WP_Term)。どちらかが未設定なら空の配列
function get_case_post_url_terms($post_id)
{
  $result = array();
  foreach (array('case_sector', 'case_service') as $taxonomy) {
    $terms = get_the_terms($post_id, $taxonomy);
    if (empty($terms) || is_wp_error($terms)) return array();
    $result[$taxonomy] = $terms[0];
  }
  return $result;
}

// カテゴリーの配列（上の階層から順）からパスを作る
// 例：startup・growth-capital → /case/startup/growth-capital/
function get_case_term_path($terms)
{
  $slugs = array_map(function ($term) {
    return $term->slug;
  }, array_values($terms));
  return '/case/' . (empty($slugs) ? '' : implode('/', $slugs) . '/');
}

// 3次（サービス）のサービス紹介ページのURL（記事ページの情報欄「サービス」のリンク先）
// 対応表にない3次は空文字を返す（リンクにせず文字だけ表示する）
function get_case_service_page_url($service_term)
{
  $paths = array(
    'bootup'           => '/service/bootup/',
    'bootup-listingon' => '/service/bootup-listingon/',
    'beyond-borders'   => '/service/beyond-borders/',
    'pennyshot-club'   => '/service/pennyshot-club/',
  );
  return isset($paths[$service_term->slug]) ? home_url($paths[$service_term->slug]) : '';
}

// 1次ごとに使えない3次（サービス）のスラッグ（パス構成の資料 case-*.png で取り消し線になっているもの）
// 組み合わせが変わったときは、ここだけを直す。次の3か所で使っている
// ・絞り込みモーダルのタグ（get_case_filter_terms()）
// ・投稿画面で1次に合わせて3次の選択肢を絞る（assets/js/admin-case-terms.js）
// ・保存時のチェック（get_case_term_error()）
function get_case_excluded_service_slugs()
{
  return array(
    'startup'    => array('beyond-borders'),
    'corporate'  => array('pennyshot-club'),
    'individual' => array('pennyshot-club'),
  );
}

// 絞り込みモーダルに表示する2次・3次カテゴリーを、作成順で取得
// 1次ごとに選べないカテゴリー（パス構成の資料で取り消し線になっているもの）は除く
// 例：get_case_filter_terms('case_service', 'startup') → BootUp! / BootUp!×ListingOn! / PennyShot Club（Beyond Borders を除く）
function get_case_filter_terms($taxonomy, $sector_slug)
{
  // 1次ごとに選べないカテゴリーのスラッグ（2次はすべての1次で選べるので指定なし）
  $excluded_services = get_case_excluded_service_slugs();
  $excluded_slugs = ($taxonomy === 'case_service' && isset($excluded_services[$sector_slug])) ? $excluded_services[$sector_slug] : array();

  $terms = get_terms(array(
    'taxonomy'   => $taxonomy,
    'hide_empty' => false,
    'orderby'    => 'term_id',
  ));
  if (is_wp_error($terms)) return array();

  return array_values(array_filter($terms, function ($term) use ($excluded_slugs) {
    return !in_array($term->slug, $excluded_slugs, true);
  }));
}

// 絞り込みモーダルに表示するタグ：その1次の公開記事で使われているカテゴリーだけを、作成順で取得
// （get_case_filter_terms() のうち、その1次の公開記事に1件以上付いているもの。未使用のカテゴリーは表示しない）
// ※ URLパラメータの確認（get_case_selected_filters()）は get_case_filter_terms() のまま。
//   未使用のカテゴリーをURLで直接指定した場合は、今までどおり絞り込み結果0件（「まだ投稿がありません」）になる
function get_case_used_filter_terms($taxonomy, $sector_slug)
{
  $used_ids = wp_list_pluck(get_case_terms($taxonomy, array('case_sector' => $sector_slug)), 'term_id');
  return array_values(array_filter(get_case_filter_terms($taxonomy, $sector_slug), function ($term) use ($used_ids) {
    return in_array($term->term_id, $used_ids, true);
  }));
}

// 絞り込み条件（上の階層のカテゴリー）に当てはまる公開記事があるカテゴリーを、作成順で取得
// 例：get_case_terms('case_function', array('case_sector' => 'startup')) → startup の記事に設定されている2次カテゴリー
// 一覧ページのタブなどで、記事0件のリンク先が表示されないようにする
function get_case_terms($taxonomy, $filters = array())
{
  $tax_query = array();
  foreach ($filters as $filter_taxonomy => $slug) {
    $tax_query[] = array(
      'taxonomy' => $filter_taxonomy,
      'field'    => 'slug',
      'terms'    => $slug,
    );
  }

  $post_ids = get_posts(array(
    'post_type'      => 'case_post',
    'posts_per_page' => -1,
    'fields'         => 'ids',
    'no_found_rows'  => true,
    'tax_query'      => $tax_query,
  ));
  if (empty($post_ids)) return array();

  $terms = wp_get_object_terms($post_ids, $taxonomy);
  if (is_wp_error($terms)) return array();

  // 複数の記事に同じカテゴリーが付いている場合の重複を除き、作成順に並べる
  $unique_terms = array();
  foreach ($terms as $term) {
    $unique_terms[$term->term_id] = $term;
  }
  ksort($unique_terms);
  return array_values($unique_terms);
}

// Case投稿のカテゴリーの選択をチェックし、問題があればエラーメッセージを返す（問題なければ空文字）
// ・1次・3次はそれぞれ1つだけ選ぶ
// ・2次（機能・領域）は1つ以上選ぶ（複数可）
// ・3次は、その1次で使えるもの（get_case_excluded_service_slugs() に入っていないもの）だけ
// 引数はタームIDの配列
function get_case_term_error($sector_ids, $service_ids, $function_ids)
{
  $sector_ids   = array_values(array_filter(array_map('intval', (array) $sector_ids)));
  $service_ids  = array_values(array_filter(array_map('intval', (array) $service_ids)));
  $function_ids = array_values(array_filter(array_map('intval', (array) $function_ids)));

  if (count($sector_ids) !== 1) {
    return '1次カテゴリーを1つ選択してください。';
  }
  if (count($function_ids) === 0) {
    return '2次カテゴリー（機能・領域）を1つ以上選択してください。';
  }
  if (count($service_ids) !== 1) {
    return '3次カテゴリー（サービス）を1つ選択してください。';
  }

  $sector  = get_term($sector_ids[0], 'case_sector');
  $service = get_term($service_ids[0], 'case_service');
  if (!$sector instanceof WP_Term || !$service instanceof WP_Term) {
    return '1次・3次カテゴリーを選択し直してください。';
  }

  $excluded = get_case_excluded_service_slugs();
  if (isset($excluded[$sector->slug]) && in_array($service->slug, $excluded[$sector->slug], true)) {
    return '「' . $sector->name . '」では、3次カテゴリー「' . $service->name . '」は選択できません。';
  }
  return '';
}

// 公開（予約投稿を含む）するときだけチェックする（下書きは1次・3次が未選択でも保存できる）
function is_case_publish_status($status)
{
  return in_array($status, array('publish', 'future'), true);
}

// 投稿画面（ブロックエディター）からの保存時のチェック
// 問題があれば保存を止め、投稿画面に「公開に失敗しました」とエラーメッセージを表示する
// ※ ブロックエディターはカテゴリーを記事の保存後に設定するため、save_post では送信された値を確認できない。保存前のこのフィルターで確認する
add_filter('rest_pre_insert_case_post', function ($prepared_post, $request) {
  $post_id = isset($prepared_post->ID) ? (int) $prepared_post->ID : 0;

  // 保存後の公開状態（送信されていなければ今の状態）
  $status = isset($prepared_post->post_status) ? $prepared_post->post_status : ($post_id ? get_post_status($post_id) : 'draft');
  if (!is_case_publish_status($status)) return $prepared_post;

  // 送信されたカテゴリー（変更していなければ送信されないので、今保存されているもの）
  $term_ids = array();
  foreach (array('case_sector', 'case_service', 'case_function') as $taxonomy) {
    if (isset($request[$taxonomy])) {
      $term_ids[$taxonomy] = $request[$taxonomy];
    } else {
      $term_ids[$taxonomy] = $post_id ? wp_get_object_terms($post_id, $taxonomy, array('fields' => 'ids')) : array();
    }
  }

  $error = get_case_term_error($term_ids['case_sector'], $term_ids['case_service'], $term_ids['case_function']);
  if ($error !== '') {
    return new WP_Error('case_invalid_terms', $error, array('status' => 400));
  }
  return $prepared_post;
}, 10, 2);

// 投稿画面以外（一覧のクイック編集で公開状態を変えた場合など）の保存時のチェック
// 問題があれば下書きに戻し、一覧画面にエラーメッセージを表示する
add_action('save_post_case_post', 'check_case_post_terms_on_save', 10, 2);
function check_case_post_terms_on_save($post_id, $post)
{
  if (defined('REST_REQUEST') && REST_REQUEST) return; // 投稿画面からの保存は rest_pre_insert_case_post で確認済み
  if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) return;
  if (!is_case_publish_status($post->post_status)) return;

  $error = get_case_term_error(
    wp_get_object_terms($post_id, 'case_sector', array('fields' => 'ids')),
    wp_get_object_terms($post_id, 'case_service', array('fields' => 'ids')),
    wp_get_object_terms($post_id, 'case_function', array('fields' => 'ids'))
  );
  if ($error === '') return;

  // 下書きに戻す（この中で save_post が再度呼ばれるので、一時的に外す）
  remove_action('save_post_case_post', 'check_case_post_terms_on_save', 10);
  wp_update_post(array('ID' => $post_id, 'post_status' => 'draft'));
  add_action('save_post_case_post', 'check_case_post_terms_on_save', 10, 2);

  set_transient('case_term_error_' . get_current_user_id(), '「' . $post->post_title . '」を下書きに戻しました。' . $error, 60);
}

// 上のチェックで下書きに戻したときのメッセージを、管理画面に表示する
add_action('admin_notices', function () {
  $key   = 'case_term_error_' . get_current_user_id();
  $error = get_transient($key);
  if ($error === false) return;
  delete_transient($key);
  echo '<div class="notice notice-error is-dismissible"><p>' . esc_html($error) . '</p></div>';
});

// Case投稿の投稿画面（ブロックエディター）で、1次・3次カテゴリーの選択欄を差し替えるJS
// ・1次・3次は1つだけ選べる（ラジオボタン）
// ・1次を選ぶまで3次は選べない。1次を選ぶと、その1次で使える3次だけを表示する
add_action('enqueue_block_editor_assets', function () {
  $screen = get_current_screen();
  if (!$screen || $screen->post_type !== 'case_post') return;

  $path = '/assets/js/admin-case-terms.js';
  wp_enqueue_script(
    'admin-case-terms',
    get_template_directory_uri() . $path,
    array('wp-hooks', 'wp-element', 'wp-data', 'wp-components', 'wp-core-data', 'wp-editor'),
    filemtime(get_template_directory() . $path),
    true
  );
  // 1次ごとに使えない3次のスラッグ（get_case_excluded_service_slugs()）をJSに渡す
  wp_add_inline_script(
    'admin-case-terms',
    'window.caseTermsConfig = ' . wp_json_encode(array('excludedServices' => get_case_excluded_service_slugs())) . ';',
    'before'
  );
});

// 1次一覧（/case/{1次}/）の絞り込みに使うURLパラメータ名と、対応するタクソノミー
// 例：/case/startup/?service=bootup,bootup-listingon&function=growth-capital
function get_case_filter_param_taxonomies()
{
  return array(
    'service'  => 'case_service',  // 3次（サービス）
    'function' => 'case_function', // 2次（機能・領域）
  );
}

// URLパラメータから、選択中の絞り込み条件を取得する
// 戻り値：array('service' => array(WP_Term, ...), 'function' => array(WP_Term, ...))
// ・カンマ区切りの値を分けて、その1次で選べるカテゴリー（get_case_filter_terms()）だけを残す（存在しないスラッグは無視）
// ・並び順はモーダルと同じ作成順にする（URLに書かれた順ではない）
function get_case_selected_filters($sector_slug)
{
  $selected = array();
  foreach (get_case_filter_param_taxonomies() as $param => $taxonomy) {
    $selected[$param] = array();
    if (!isset($_GET[$param]) || !is_string($_GET[$param])) continue;

    $slugs = array_map('sanitize_title', explode(',', wp_unslash($_GET[$param])));
    foreach (get_case_filter_terms($taxonomy, $sector_slug) as $term) {
      if (in_array($term->slug, $slugs, true)) {
        $selected[$param][] = $term;
      }
    }
  }
  return $selected;
}

// 絞り込み条件から、1次一覧のURLを作る
// 例：get_case_filter_url($sector, array('service' => array('bootup'), 'function' => array())) → /case/startup/?service=bootup
// 条件がすべて空なら /case/{1次}/ を返す
function get_case_filter_url($sector, $slugs_by_param)
{
  $url = home_url(get_case_term_path(array($sector)));
  $query = array();
  foreach ($slugs_by_param as $param => $slugs) {
    if (!empty($slugs)) {
      $query[] = $param . '=' . implode(',', array_map('rawurlencode', $slugs)); // カンマは %2C にせずそのまま区切りに使う
    }
  }
  return empty($query) ? $url : $url . '?' . implode('&', $query);
}

// 1次一覧（/case/{1次}/）だけ、ページの切り替えをアニメーションでつなぐ（View Transitions）
// 絞り込みの適用・解除のたびにページを読み込み直すため、画面が白くなったり上下に動いたりするのを目立たなくする
// ・切り替え前後のページの両方にこの指定が必要なので、1次一覧から1次一覧へ移動したときだけ効く（他のページには影響しない）
// ・対応していないブラウザ（Firefox など）では、通常のページ移動になる
add_action('wp_head', function () {
  if (!is_tax('case_sector')) return;
  echo '<style>@view-transition { navigation: auto; }</style>' . "\n";
});

// 1次一覧の記事を、URLパラメータの条件で絞り込む
// ・同じグループの中（例：BootUp! と BootUp!×ListingOn!）は「または」（OR：どちらかが付いている記事）
// ・グループ同士（サービス と 機能・領域）は「かつ」（AND：両方の条件に当てはまる記事）
add_action('pre_get_posts', function ($query) {
  if (is_admin() || !$query->is_main_query() || !$query->is_tax('case_sector')) return;

  $sector_slug = $query->get('case_sector');
  $selected    = get_case_selected_filters($sector_slug);
  $taxonomies  = get_case_filter_param_taxonomies();

  // 1次の条件を先頭に入れておく
  // （先頭にしないと、表示中のカテゴリー（get_queried_object()）が3次・2次の方になり、1次一覧のテンプレートで表示されなくなるため）
  $tax_query = array(
    'relation' => 'AND',
    array(
      'taxonomy' => 'case_sector',
      'field'    => 'slug',
      'terms'    => $sector_slug,
    ),
  );
  foreach ($selected as $param => $terms) {
    if (empty($terms)) continue;
    $tax_query[] = array(
      'taxonomy' => $taxonomies[$param],
      'field'    => 'slug',
      'terms'    => wp_list_pluck($terms, 'slug'),
      'operator' => 'IN',
    );
  }
  if (count($tax_query) > 2) {
    $query->set('tax_query', $tax_query);
  }
});

// 絞り込みモーダルで「適用」の数字（絞り込んだときの記事数）をブラウザ側で数えるためのデータ
// その1次の公開記事ごとに、付いている3次・2次のスラッグを返す
// 例：array(array('service' => array('bootup'), 'function' => array('growth-capital', 'experience-design')), ...)
function get_case_filter_count_data($sector_slug)
{
  $post_ids = get_posts(array(
    'post_type'      => 'case_post',
    'posts_per_page' => -1,
    'fields'         => 'ids',
    'no_found_rows'  => true,
    'tax_query'      => array(
      array(
        'taxonomy' => 'case_sector',
        'field'    => 'slug',
        'terms'    => $sector_slug,
      ),
    ),
  ));
  if (empty($post_ids)) return array();
  update_object_term_cache($post_ids, 'case_post'); // カテゴリーをまとめて読み込んでおく

  $data = array();
  foreach ($post_ids as $post_id) {
    $item = array();
    foreach (get_case_filter_param_taxonomies() as $param => $taxonomy) {
      $terms = get_the_terms($post_id, $taxonomy);
      $item[$param] = (!empty($terms) && !is_wp_error($terms)) ? wp_list_pluck($terms, 'slug') : array();
    }
    $data[] = $item;
  }
  return $data;
}

// /case/{1次}/{2次}/、/case/{1次}/{3次}/ を 1次の一覧 /case/{1次}/ へリダイレクトする
// 例：/case/startup/experience-design/ → /case/startup/、/case/startup/bootup/ → /case/startup/
// 1次が存在しない、または2階層目が2次・3次のどちらでもないURL（例：/case/startup/xxx/）は 404 にする
// （そのままにすると、1次の一覧として表示されてしまうため）
add_action('template_redirect', function () {
  $sector_slug = get_query_var('case_sector');
  $sub_slug    = get_query_var('case_function'); // 2階層目のスラッグ（2次・3次のどちらか。custom_case_rewrite() 参照）
  if ($sector_slug === '' || $sub_slug === '') return;

  $sector = get_term_by('slug', $sector_slug, 'case_sector');
  $sub    = get_term_by('slug', $sub_slug, 'case_function') ?: get_term_by('slug', $sub_slug, 'case_service');
  if ($sector && $sub) {
    wp_safe_redirect(home_url(get_case_term_path(array($sector))), 301);
    exit;
  }

  global $wp_query;
  $wp_query->set_404();
  status_header(404);
  nocache_headers();
});

// 記事のURLの1次・3次の部分が正しくないときは、正しい記事URLへリダイレクトする
// 例：/case/corporate/bootup/test2/、/case/aaa/bbb/test2/ → /case/startup/pennyshot-club/test2/
// 記事のURLは /case/{1次}/{3次}/{投稿名}/ で、リライトルール（custom_case_rewrite()）は投稿名だけで記事を探すため、
// 1次・3次の部分が違っていても記事が表示されてしまう（同じ記事が複数のURLで開けてしまう）。
// 投稿後に1次・3次を変えた場合も、古いURLから新しいURLへ移動できるようにする
// ※ プレビュー・非公開の記事は対象外（管理画面からの確認を妨げないため）
// ※ URLのパラメータ（?utm_source=… など）はリダイレクト先にも引き継ぐ
add_action('template_redirect', function () {
  if (!is_singular('case_post') || is_preview()) return;

  $post = get_queried_object();
  if (!$post instanceof WP_Post || $post->post_status !== 'publish') return;

  $permalink = get_permalink($post);
  $expected  = rawurldecode((string) wp_parse_url($permalink, PHP_URL_PATH));
  $requested = rawurldecode((string) wp_parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
  if (untrailingslashit($expected) === untrailingslashit($requested)) return;

  $query = wp_parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
  if ($query) {
    $permalink .= (strpos($permalink, '?') === false ? '?' : '&') . $query;
  }
  wp_safe_redirect($permalink, 301);
  exit;
});


/*----------------------------------------------------------*/
/* R&Dメディア：公開記事のあるカテゴリーの取得・noindex制御 */
/*----------------------------------------------------------*/
// 公開記事が1件以上あるR&Dメディアカテゴリーを作成順（問い・機会探索 → 未来洞察・リサーチ → 仮説・実験）で取得
// R&Dページのセクション・一覧ページのタブ表示と noindex の判定で同じ条件を使い、表示と index の状態がずれないようにする
function get_rd_media_terms()
{
  $terms = get_terms(array(
    'taxonomy'   => 'rd_media_category',
    'hide_empty' => true,
    'orderby'    => 'term_id',
  ));
  return is_wp_error($terms) ? array() : $terms;
}

// AIOSEOのサイトマップ表示用スタイル（/default-sitemap.xsl）で「R&Dメディア投稿 サイトマップ」が真っ白になる対策
// AIOSEOはこのスタイルに投稿タイプ・タクソノミーの名前（singular_name）を変換せずに書き込むため、
// 名前の「&」でXMLとして読み込めずエラーになる（AIOSEO v5.0.3 時点の不具合）。
// このスタイルを生成するリクエストのときだけ「&」を「&amp;」に変換し、管理画面などの表示は変えない
function is_aioseo_sitemap_xsl_request()
{
  $path = isset($_SERVER['REQUEST_URI']) ? wp_parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
  return is_string($path) && substr($path, -strlen('/default-sitemap.xsl')) === '/default-sitemap.xsl';
}

function escape_label_for_aioseo_sitemap_xsl($labels)
{
  if (is_aioseo_sitemap_xsl_request()) {
    $labels->singular_name = esc_html($labels->singular_name);
  }
  return $labels;
}
add_filter('post_type_labels_rd_media_post', 'escape_label_for_aioseo_sitemap_xsl');
add_filter('taxonomy_labels_rd_media_category', 'escape_label_for_aioseo_sitemap_xsl');

// AIOSEOが出力する robots メタに noindex を追加する
// （AIOSEOが robots メタを出力しているため、テーマで <meta name="robots"> を直接出すと重複するので、AIOSEOのフィルターで制御する）
// ・/rd/insights/カテゴリスラッグ/：そのカテゴリーの公開記事が0件なら noindex
// ・/rd/insights/：公開記事のあるカテゴリーが1つもなければ noindex
// ・/rd/media/（R&Dの子ページ）：同上。記事0件のときは R&D Media のセクションが非表示になり中身がないため
// ・/case/{1次}/（Case投稿の1次一覧）：その1次カテゴリーの公開記事が0件なら noindex
// ・/case/（Case投稿の全記事一覧）：公開記事のある1次カテゴリーが1つもなければ noindex
// 記事が入ると条件から外れ、AIOSEOの通常の設定（index）に戻る
// ※ 記事0件のページも noindex になるだけで、画面は表示される（タブには公開記事のあるカテゴリーしか出さないので、タブからはリンクされない）
add_filter('aioseo_robots_meta', function ($attributes) {
  if (is_tax('rd_media_category')) {
    $term = get_queried_object();
    if ($term instanceof WP_Term && $term->count === 0) {
      $attributes['noindex'] = 'noindex';
    }
  } elseif (is_post_type_archive('rd_media_post') || is_page('rd/media')) {
    if (empty(get_rd_media_terms())) {
      $attributes['noindex'] = 'noindex';
    }
  } elseif (is_tax('case_sector')) {
    $term = get_queried_object();
    if ($term instanceof WP_Term && $term->count === 0) {
      $attributes['noindex'] = 'noindex';
    }
  } elseif (is_post_type_archive('case_post')) {
    if (empty(get_case_terms('case_sector'))) {
      $attributes['noindex'] = 'noindex';
    }
  }
  return $attributes;
});


// タイトルタグ出力
add_theme_support('title-tag');
function rewrite_separator($separator)
{
  $separator = '|';
  return $separator;
}
add_filter('document_title_separator', 'rewrite_separator');


/*----------------------------------------------------------*/
/* Contact Form 7で自動挿入されるPタグ、brタグを削除 */
/*----------------------------------------------------------*/
add_filter('wpcf7_autop_or_not', 'wpcf7_autop_return_false');
function wpcf7_autop_return_false()
{
  return false;
}


/*----------------------------------------------------------*/
/* Public Post Previewの有効期限変更（30日） */
/*----------------------------------------------------------*/
add_filter( 'ppp_nonce_life', 'my_nonce_life' );
function my_nonce_life() {
    return 60 * 60 * 24 * 30;
}

/*----------------------------------------------------------*/
/* 管理画面の投稿カテゴリー_選択を１つのみにする */
/*----------------------------------------------------------*/
function limit_category_to_one()
{
?>
  <script>
    wp.domReady(function() {

      const {
        select,
        subscribe,
        dispatch
      } = wp.data;

      let previousCategories = [];

      subscribe(function() {

        const currentCategories = select('core/editor').getEditedPostAttribute('categories');

        if (!currentCategories) return;

        // 2つ以上選択された場合
        if (currentCategories.length > 1) {

          // 最後に選択されたものだけ残す
          const lastSelected = currentCategories[currentCategories.length - 1];

          dispatch('core/editor').editPost({
            categories: [lastSelected]
          });

        }

        previousCategories = currentCategories;

      });

    });
  </script>
<?php
}
add_action('admin_footer-post.php', 'limit_category_to_one');
add_action('admin_footer-post-new.php', 'limit_category_to_one');


/*----------------------------------------------------------*/
/* 事例（case）：投稿タイプ・タクソノミー登録 */
/*----------------------------------------------------------*/
// add_action('init', function () {

//   // 事例
//   register_post_type('case', [
//     'label' => '事例投稿',
//     'public' => true,
//     'menu_position' => 7,
//     'menu_icon' => 'dashicons-admin-post',
//     'supports' => ['thumbnail', 'title', 'editor'],
//     'has_archive' => true,
//     'show_in_rest' => true,
//     'rewrite' => ['slug' => 'case', 'with_front' => false],
//   ]);

//   // カテゴリ1
//   register_taxonomy('case_sector', 'case', [
//     'label' => 'カテゴリ1',
//     'hierarchical' => true,
//     'show_in_rest' => true,
//     'show_admin_column' => true,
//     'rewrite' => false,
//   ]);

//   // カテゴリ2
//   register_taxonomy('case_service', 'case', [
//     'label' => 'カテゴリ2',
//     'hierarchical' => true,
//     'show_in_rest' => true,
//     'show_admin_column' => true,
//     'rewrite' => false,
//   ]);

//   // カテゴリ3
//   register_taxonomy('case_program', 'case', [
//     'label' => 'カテゴリ3',
//     'hierarchical' => true,
//     'show_in_rest' => true,
//     'show_admin_column' => true,
//     'rewrite' => false,
//   ]);
// });


/*----------------------------------------------------------*/
/* 事例：タームの初期登録 */
/*----------------------------------------------------------*/
// add_action('init', function () {

//   $case_sector_terms = ['startup', 'corporate', 'individual'];
//   foreach ($case_sector_terms as $slug) {
//     if (!term_exists($slug, 'case_sector')) {
//       wp_insert_term($slug, 'case_sector', ['slug' => $slug]);
//     }
//   }

//   $case_service_terms = [
//     'growth-capital',
//     'experience-design',
//     'advanced-tech',
//     'people-architect',
//     'integrate-systems',
//   ];
//   foreach ($case_service_terms as $slug) {
//     if (!term_exists($slug, 'case_service')) {
//       wp_insert_term($slug, 'case_service', ['slug' => $slug]);
//     }
//   }

//   $case_program_terms = [
//     'bootup',
//     'bootup-listingon',
//     'beyond-borders',
//     'pennyshot-club',
//   ];
//   foreach ($case_program_terms as $slug) {
//     if (!term_exists($slug, 'case_program')) {
//       wp_insert_term($slug, 'case_program', ['slug' => $slug]);
//     }
//   }
// }, 20);


/*----------------------------------------------------------*/
/* 事例：パーマリンクを /case/{sector}/{service}/{program}/{投稿名}/ に変更 */
/*----------------------------------------------------------*/
// add_filter('post_type_link', function ($url, $post) {
//   if ($post->post_type !== 'case') return $url;

//   $sector_terms = get_the_terms($post->ID, 'case_sector');
//   $service_terms = get_the_terms($post->ID, 'case_service');
//   $program_terms = get_the_terms($post->ID, 'case_program');

//   if (empty($sector_terms) || is_wp_error($sector_terms)) return $url;
//   if (empty($service_terms) || is_wp_error($service_terms)) return $url;
//   if (empty($program_terms) || is_wp_error($program_terms)) return $url;

//   $sector_slug = $sector_terms[0]->slug;
//   $service_slug = $service_terms[0]->slug;
//   $program_slug = $program_terms[0]->slug;

//   return home_url('/case/' . $sector_slug . '/' . $service_slug . '/' . $program_slug . '/' . $post->post_name . '/');
// }, 10, 2);

// // /case/{sector}/{service}/{program}/{投稿名}/ のリライトルール
// function custom_case_rewrite()
// {
//   // 個別記事
//   add_rewrite_rule(
//     '^case/([^/]+)/([^/]+)/([^/]+)/([^/]+)/?$',
//     'index.php?post_type=case&name=$matches[4]',
//     'top'
//   );

//   // /case/ アーカイブ
//   add_rewrite_rule(
//     '^case/?$',
//     'index.php?post_type=case',
//     'top'
//   );

//   // /case/{sector}/ 大カテゴリ一覧
//   add_rewrite_rule(
//     '^case/([^/]+)/?$',
//     'index.php?case_sector=$matches[1]',
//     'top'
//   );

//   // /case/{sector}/{service}/ 中カテゴリ一覧
//   add_rewrite_rule(
//     '^case/([^/]+)/([^/]+)/?$',
//     'index.php?case_sector=$matches[1]&case_service=$matches[2]',
//     'top'
//   );
// }
// add_action('init', 'custom_case_rewrite');


// require_once get_template_directory() . '/inc/case-labels.php';




