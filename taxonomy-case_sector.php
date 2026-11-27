<?php get_header(); ?>

<?php
// /case/{1次}/ の一覧（2次・3次の一覧ページは持たず、functions.php の template_redirect で /case/{1次}/ へリダイレクトしている）
// 2次・3次での絞り込みは、絞り込みモーダル（今後追加）で行う
$current_sector = get_queried_object();

// 公開記事のある1次カテゴリー（functions.php の get_case_terms()）
$terms = get_case_terms('case_sector');
?>

<!-- メディア一覧（taxonomy-media_category.php）と同じ見た目にするため、id はメディア一覧と共通の media_post を使用 -->
<main id="media_post" class="case-insights">
  <div class="p_header">
    <?php get_template_part('template-parts/p-header'); ?>
    <div class="inner">
      <div class="sec_title">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/title.png" alt="">
        <div class="sec_title_text">
          <h1>Case</h1>
          <p class="sec_title_jp">事例</p>
        </div>
      </div>
    </div>
  </div>

  <section class="section-archive section">
    <div class="inner">

      <div class="news_contents">
        <?php if (!empty($terms)) : ?>
          <!-- タブ（1次カテゴリー） -->
          <div class="archive__tab sp-none">
            <ul class="archive__tab__list">
              <li class="archive__tab__item">
                <a href="<?php echo esc_url(home_url('/case/')); ?>">
                  <p class="medium">すべて</p>
                </a>
              </li>

              <?php foreach ($terms as $term) : ?>
                <li class="archive__tab__item <?php echo ($current_sector->term_id == $term->term_id) ? 'is-active' : ''; ?>">
                  <a href="<?php echo esc_url(home_url(get_case_term_path(array($term)))); ?>">
                    <p class="medium"><?php echo esc_html($term->name); ?></p>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <!-- SP用カスタムドロップダウン（1次カテゴリー） -->
          <div class="archive__dropdown">
            <!-- 選択中のタブ -->
            <div class="archive__dropdown__selected archive__tab__item is-active">
              <p class="medium"><?php echo esc_html($current_sector->name); ?></p>
              <span class="archive__dropdown__arrow"></span>
            </div>

            <!-- ドロップダウンリスト -->
            <ul class="archive__dropdown__list">
              <li class="archive__tab__item">
                <a href="<?php echo esc_url(home_url('/case/')); ?>">
                  <p>すべて</p>
                </a>
              </li>
              <?php foreach ($terms as $term) : ?>
                <li class="archive__tab__item <?php echo ($current_sector->term_id == $term->term_id) ? 'is-active' : ''; ?>">
                  <a href="<?php echo esc_url(home_url(get_case_term_path(array($term)))); ?>">
                    <p><?php echo esc_html($term->name); ?></p>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <!-- カテゴリー名表示 -->
        <h2 class="mt-60"><?php echo esc_html($current_sector->name); ?></h2>

        <!-- 記事リスト -->
        <?php if (have_posts()) : ?>
          <ul class="archive__list mt-24 pb-4">
            <?php while (have_posts()) : the_post(); ?>
              <li class="archive__item">
                <a href="<?php the_permalink(); ?>">
                  <div class="archive__item__wrapper">
                    <!-- サムネイル -->
                    <div class="thumbnail">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail(''); ?>
                      <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/no-image.png" alt="">
                      <?php endif; ?>
                    </div>

                    <!-- タイトル -->
                    <p class="title bold mt-12 line-height-15"><?php the_title(); ?></p>
                  </div>
                </a>
              </li>
            <?php endwhile; ?>
          </ul>
        <?php else : ?>
          <p class="center no-post mt-24">準備中</p>
        <?php endif; ?>
      </div>

      <!-- ページネーション -->
      <?php if ($wp_query->max_num_pages > 1) : ?>
        <div class="pagenation">
          <?php
          $args = array(
            'mid_size' => 3,
            'prev_text' => ' ',
            'next_text' => ' ',
            'screen_reader_text' => ' ',
          );

          the_posts_pagination($args);
          ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <?php get_sidebar('contact'); ?>

</main>

<?php get_footer(); ?>
