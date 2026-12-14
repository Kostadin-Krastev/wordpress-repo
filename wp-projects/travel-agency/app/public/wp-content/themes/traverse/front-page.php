<?php get_header();?>
<!----------------- HERO SECTION -------------------->
<?php
$args = array(
  'post_type'      => 'hero_section',
  'posts_per_page' => 5,
);
$custom_query_slide = new WP_Query($args);
?>
<section id="hero">
    <div class="quarterCircle"></div>

    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <?php
           $i = 0;
            if ($custom_query_slide->have_posts()) :
            while ($custom_query_slide->have_posts()) :
             $custom_query_slide->the_post();
            $i++;
            $slide_image     = get_field('slide_image');
            $big_title       = get_field('big_title');
            $secondary_title = get_field('secondary_title');
            $paragraph       = get_field('paragraph');
            $button_title    = get_field('button_title');
            ?>
        <div class="carousel-item">
          <div class="row">
            <div class="col-lg-5 col-md-4 ">
              <div class="hero-text-container">

                <div class="hero-big-text-container">
                  <div class="hero-title-container">
                    <h2>
                      <?php echo $secondary_title; ?>
                    </h2>
                    <h1>
                      <?php echo $big_title; ?>
                    </h1>
                  </div>
                  <h4>
                    <?php echo $paragraph ?>
                  </h4>
                  <div>
                    <a href="#" class="btn faqButton" role="button"><?php echo $button_title ?></a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-7 col-md-8">
              <div id="back-hero-image">
                <div class="hero-image-container">
                  <img
                    src="<?php echo $slide_image['url']; ?>"
                    alt="<?php echo $slide_image['alt']; ?>">
                </div>
              </div>
            </div>
          </div>
        </div>
            <?php 
            endwhile;
            wp_reset_postdata();
          endif;
            ?>
      </div>
    </div>
  </section>


  <!--------------------------------------------------------- Hero Section End ------------------------------------------------->

  <!---------------------------------Help section start---------------------------------------------->
  <?php 
    $help = get_field('help');

    if($help):
      $primary_title = $help['primary_title'];
      $secondary_title = $help['secondary_title'];
      $first_icon = $help['first_icon'];
      $second_icon = $help['second_icon'];
      $third_icon = $help['third_icon'];
      $fourth_icon = $help['fourth_icon'];
      $another_title = $help['another_title'];
      $description = $help['description'];
      $help_image = $help['help_image'];
  ?>
  <section id="help">
    <div class="heading"><img
        src="<?php bloginfo('template_directory'); ?>/assets/images/rectangles.svg" />
      <h2>
        <?php echo $primary_title; ?>
      </h2>
    </div>
    <div class="headingShadow">
      <h1><?php echo $primary_title; ?></h1>
    </div>

    <!-- Bubbles Row Start -->
    <div id="help-row-container">
      <h4><?php echo $secondary_title; ?></h4>
      <div class="row">
        <div class="col-md-3 col-sm-6">
          <div class="help-bubble-container">
            <div class="help-dashed-container">
              <div>
                <img
                  src="<?php echo $first_icon['icon']; ?>"
                  alt="icon" class="help-images">
              </div>
            </div>
          </div>
          <p><?php echo $first_icon['text']; ?></p>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="help-bubble-container">
            <div class="help-dashed-container">
              <div>
                <img
                  src="<?php echo $second_icon['icon']; ?>"
                  alt="icon" class="help-images">
              </div>
            </div>
          </div>
          <p><?php echo $second_icon['text']; ?></p>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="help-bubble-container">
            <div class="help-dashed-container">
              <div>
                <img
                  src="<?php echo $third_icon['icon']; ?>"
                  alt="icon" class="help-images">
              </div>
            </div>
          </div>
          <p><?php echo $third_icon['text']; ?></p>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="help-bubble-container">
            <div class="help-dashed-container">
              <div>
                <img
                  src="<?php echo $fourth_icon['icon']; ?>"
                  alt="icon" class="help-images">
              </div>
            </div>
          </div>
          <p><?php echo $fourth_icon['text']; ?></p>
        </div>
      </div>
    </div>
    <div id="help-row-two-container">
      <div class="row">
        <div class="col-lg-6">
          <div class="back-help-image">
            <div class="help-image-container">
              <img
                src="<?php echo $help_image; ?>"
                alt="next" style="width:100%;height:100%" />
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div>
            <div class="heading"><img
                src="<?php bloginfo('template_directory'); ?>/assets/images/rectangles.svg" />
              <h2>
                <?php echo $another_title; ?>
              </h2>
            </div>
            <p>
              <?php echo $description ?>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php 
    endif;
    $how_it_works = get_field('how_it_works');
    if($how_it_works):
      $primary_title = $how_it_works['primary_title'];
      $paragraph = $how_it_works['paragraph'];
      $button_title = $how_it_works['button_title'];
      $button_link = $how_it_works['button_link'];
      $first_step = $how_it_works['first_step'];
      $second_step = $how_it_works['second_step'];
      $third_step = $how_it_works['third_step'];
      $fourth_step = $how_it_works['fourth_step'];

  ?>
  <!--Help section End************************************************************** -->

  <!---------------------------------Steps section start---------------------------------------------->
  <section id="steps">
    <div class="heading"><img
        src="<?php bloginfo('template_directory') ?>/assets/images/rectangles.svg" />
      <h2>
        <?php echo $primary_title; ?>
      </h2>
    </div>
    <div class="headingShadow">
      <?php if($primary_title) : ?>
      <h1><?php echo $primary_title; ?></h1>
      <?php endif ?>
    </div>
    <div id="steps-text-container">
      <?php if($paragraph) : ?>
      <p><?php echo $paragraph; ?></p>
      <?php endif ?>
    </div>
    <div id="steps-big-container">
      <div id="steps-circles-container">
        <div class="steps-one-circle-container">
          <div class="steps-numbers-light">
            <span class="step-number-text">01</span>
          </div>
          <img
            src="<?php bloginfo('template_directory'); ?>/assets/images/circleArrow.svg"
            style="width: 100%;" />
            <?php 
              $first_step_title = $first_step['step_title'];
              $first_step_text = $first_step['step_text'];
              $first_step_icon = $first_step['icon'];
            ?>

          <div class="steps-white-circle">
            <?php if($first_step_icon) : ?>
            <img
              src="<?php echo $first_step_icon; ?>"
              class="steps-icons" />
              <?php endif; ?>
            <div class="step-light-text">
              <?php if($first_step_title) : ?>
              <h5><?php echo $first_step_title; ?></h5>
              <?php 
              endif;
              if($first_step_text) :
              ?>
              <p><?php echo $first_step_text; ?></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="steps-one-circle-container">
          <div class="steps-numbers">
            <span class="step-number-text">02</span>
          </div>
          <img
            src="<?php bloginfo('template_directory'); ?>/assets/images/circleArrow.svg"
            style="width: 100%;" />
            <?php 
            $second_step_title = $second_step['step_title'];
            $second_step_text = $second_step['step_text'];
            $second_step_icon = $second_step['icon'];
            ?>
          <div class="steps-white-circle">
            <?php if($second_step_icon) : ?>
            <img
              src="<?php echo $second_step_icon; ?>"
              class="steps-icons" />
              <?php endif; ?>
            <div class="step-dark-text">
              <?php if($second_step_title) : ?>
              <h5><?php echo $second_step_title ?></h5>
              <?php 
              endif;
              If($second_step_text) : 
              ?>
              <p><?php echo $second_step_text; ?></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="steps-one-circle-container">
          <div class="steps-numbers-light">
            <span class="step-number-text">03</span>
          </div>
          <img
            src="<?php bloginfo('template_directory'); ?>/assets/images/circleArrow.svg"
            style="width: 100%;" />
              <?php 
              $third_step_title = $third_step['step_title'];
              $third_step_text = $third_step['step_text'];
              $third_step_icon = $third_step['icon'];
              ?>
          <div class="steps-white-circle">
            <?php if($third_step_icon) : ?>
            <img
              src="<?php echo $third_step_icon; ?>"
              class="steps-icons" />
              <?php endif ?>
            <div class="step-light-text">
              <?php if($third_step_title) : ?>
              <h5><?php echo $third_step_title; ?></h5>
              <?php 
              endif;
              if($third_step_text) :
              ?>
              <p>
                <?php echo $third_step_text; ?>
              </p>
              <?php endif ?>
            </div>
          </div>
        </div>
        <div class="steps-one-circle-container">
          <div class="steps-numbers">
            <span class="step-number-text">04</span>
          </div>
          <img
            src="<?php bloginfo('template_directory'); ?>/assets/images/no-arrow-circle.svg"
            style="width: 80%;" />
            <?php 
            $fourth_step_title = $fourth_step['step_title'];
            $fourth_step_text = $fourth_step['step_text'];
            $fourth_step_icon = $fourth_step['icon'];
            ?>
          <div id="last-step-white-circle">
            <?php if($fourth_step_icon) : ?>
            <img
              src="<?php echo $fourth_step_icon; ?>"
              class="steps-icons" />
              <?php endif ?>
            <div class="step-dark-text">
              <?php if($fourth_step_title) : ?>
              <h5><?php echo $fourth_step_title; ?></h5>
              <?php 
            endif; 
            if($fourth_step_text) :
            ?>
              <p>
                <?php echo $fourth_step_text; ?>
              </p>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="steps-btn-container">
      <?php if($button_title && $button_link) :?>
      <a href="<?php echo $button_link; ?>" class="btn" role="button"><?php echo $button_title; ?></a>
      <?php endif; ?>
    </div>
  </section>
  <?php 
    endif;
    $faq_section_title = get_field('faq_section_title');
    $args = array (
      'post_type' => 'faq',
      'posts_per_page' => 15 // Max number of items to retrieve
    );
    $custom_query_faq = new WP_Query($args);
    $question_answear = get_field('qa');
    if($question_answear) :
      $first_question = $question_answear['first_question'];
      $second_question = $question_answear['second_question'];
      $third_question = $question_answear['third_question'];
      $fourth_question = $question_answear['fourth_question'];
  ?>
  <!---------------------------------Steps section End---------------------------------------------->
  <!--FAQ section ************************************************************** -->
  <section id="faq">
    <div class="heading"><img
        src="<?php bloginfo('template_directory'); ?>/assets/images/rectangles.svg" />
        <?php if($faq_section_title) : ?>
      <h2><?php echo $faq_section_title; ?></h2>
      <?php endif; ?>
    </div>
    <div class="headingShadow">
      <?php if($faq_section_title) : ?>
      <h1><?php echo $faq_section_title; ?></h1>
      <?php endif; ?>
    </div>
    <div class="halfCircle"></div>
    <div class="quarterCircle"></div>
    </div>
    <div class="row">
      <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="container">
          <!-- Accordion Starts-->
           <?php 
          //  If($custom_query_faq->have_posts()) :
          //     while($custom_query_faq->have_posts()) :
          //       $custom_query_faq->the_post();
          //       $question_one = $first_question['question'];
           ?>
          <div class="acc">
            <div class="questionContainer">
              <?php 
              $question_one = $first_question['question'];
              if($question_one) :
              ?>
              <h5>
                <?php echo $question_one; ?>
              </h5>
              <?php endif; ?>
              <i class="fas fa-chevron-down fa-lg chevron"></i>
            </div>
            <div class="content">
              <div class="content-inner">
                <?php 
                $answear_one = $first_question['answear'];
                If($answear_one) :
                ?>
                <p>
                  <?php echo $answear_one; ?>
                </p>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div class="acc">
            <div class="questionContainer">
              <?php 
              $question_two = $second_question['question'];
              if($question_two) :
              ?>
              <h5>
                <?php echo $question_two; ?>
              </h5>
              <?php endif ?>
              <i class="fas fa-chevron-down fa-lg chevron"></i>
            </div>
            <div class="content">
              <div class="content-inner">
                <?php 
                $answear_two = $second_question['answear'];
                if($answear_two) :
                ?>
                <p>
                  <?php echo $answear_two; ?>
                </p>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div class="acc">
            <div class="questionContainer">
              <?php 
              $question_three = $third_question['question'];
              if($question_three) :
              ?>
              <h5>
                <?php echo $question_three; ?>
              </h5>
              <?php endif; ?>
              <i class="fas fa-chevron-down fa-lg chevron"></i>
            </div>
            <div class="content">
              <div class="content-inner">
                <?php 
                $answear_three = $third_question['answear'];
                if($answear_three) :
                ?>
                <p>
                  <?php echo $answear_three; ?>
                </p>
                <?php endif ?>
              </div>
            </div>
          </div>
          <div class="acc">
            <div class="questionContainer">
              <h5>
                Do I pay extra to use your travel agency ?
              </h5>
              <i class="fas fa-chevron-down fa-lg chevron"></i>
            </div>
            <div class="content">
              <div class="content-inner">
                <p>
                  Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                  industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type
                  and scrambled it to make a type specimen book.
                </p>
              </div>
            </div>
          </div>
          <?php 
          // endwhile;
          wp_reset_postdata();
          endif;
          ?>
        </div>
      </div>
    </div>
  </section>


  <!--FAQ section End************************************************************** -->

  <!--Blog section ************************************************************** -->
  <section id="blog">
    <div class="heading"><img
        src="assets/images/rectangles.svg" />
      <h2>Latest News</h2>
    </div>
    <div class="headingShadow blogHeadingShadow">
      <h1>Latest News</h1>
    </div>
    <div class="row">
      <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-xs-12">
        <div class="postCard">
          <div class="postImage">
            <img
              src="assets/images/best_adventure.jpg" />
          </div>
          <div class="postTitle">
            <h5>Best Adventure</h5>
            <h6>February 20, 2024</h6>
          </div>
          <div class="postExcerpt">
            <p>Lorem ipsum dolor sit amet, consectetur ali adipiscing eqlit, sed do eiusmod tezelmpor incididunt ut
              labore et dolorezeli magna zel aliqua. Ut enim ad minim veniam Lorem ipsum dolor sit amet, consectetur ali
              adipiscing eqlit, sed do eiusmod tezelmpor incididunt ut labore et dolorezeli magna zel aliqua. Ut enim ad
              minim veniam...</p>
            <a href="#" class="excerptButton" role="button">Read the article <i
                class="fas fa-caret-right fa-2x"></i></a>
          </div>
        </div>
      </div>
      <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-xs-12">
        <div class="postCard">
          <div class="postImage">
            <img
              src="assets/images/traverse.png" />
          </div>
          <div class="postTitle">
            <h5>Time To Travel</h5>
            <h6>February 25, 2024</h6>
          </div>
          <div class="postExcerpt">
            <p>Lorem ipsum dolor sit amet, consectetur ali adipiscing eqlit, sed do eiusmod tezelmpor incididunt ut
              labore et dolorezeli magna zel aliqua. Ut enim ad minim veniam Lorem ipsum dolor sit amet, consectetur ali
              adipiscing eqlit, sed do eiusmod tezelmpor incididunt ut labore et dolorezeli magna zel aliqua. Ut enim ad
              minim veniam...</p>
            <a href="#" class="excerptButton" role="button">Read the article <i
                class="fas fa-caret-right fa-2x"></i></a>
          </div>
        </div>
      </div>
      <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-xs-12">
        <div class="postCard">
          <div class="postImage">
            <img
              src="assets/images/summer_destination.jpg" />
          </div>
          <div class="postTitle">
            <h5>Summer Destinations</h5>
            <h6>February 11, 2024</h6>
          </div>
          <div class="postExcerpt">
            <p>Lorem ipsum dolor sit amet, consectetur ali adipiscing eqlit, sed do eiusmod tezelmpor incididunt ut
              labore et dolorezeli magna zel aliqua. Ut enim ad minim veniam Lorem ipsum dolor sit amet, consectetur ali
              adipiscing eqlit, sed do eiusmod tezelmpor incididunt ut labore et dolorezeli magna zel aliqua. Ut enim ad
              minim veniam...</p>
            <a href="#" class="excerptButton" role="button">Read the article <i
                class="fas fa-caret-right fa-2x"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--Blog section End************************************************************** -->


  <!--Map section ************************************************************** -->
  <section id="map">
    <div class="heading"><img
        src="assets/images/rectangles.svg" />
      <h2>Contact Us</h2>
    </div>
    <div class="headingShadow">
      <h1>Contact Us</h1>
    </div>
    <div class="row">
      <div class="contactFormMobileContainer col-sm-12 col-xs-12">
        <h3>Please contact us</h3>
        <form action="" method="post" class="form" aria-label="Contact form">
          <label for="first-name-and-last-name">First and last name</label>
          <input placeholder="Lorem Ipsum Delor" size="40" type="text" value="" name="first-name-and-last-name" />
          <label for="your-email">Email</label>
          <input placeholder="lorem.ipsum@doler.com" size="40" type="email" value="" name="your-email"
            aria-required="true" />
          <label for="your-subject">Subject</label>
          <input placeholder="Lorem Ipsum Delor" size="40" type="text" value="" name="your-subject" />
          <label for="your-message">Message</label>
          <textarea placeholder="Write your inquiry here ..." cols="40" rows="4" value=""
            name="your-message"></textarea>
          <div>
            <input class="submit" type="submit" value="Send" />
          </div>
        </form>
      </div>
      <div class="iframeContainer col-xl-12 col-lg-12 col-md-12">
        <div class="contactForm">
          <h3>Please contact us</h3>
          <form action="" method="post" class="form" aria-label="Contact form">
            <label for="first-name-and-last-name">First and last name</label>
            <input placeholder="Lorem Ipsum Delor" size="40" type="text" value="" name="first-name-and-last-name" />
            <label for="your-email">Email</label>
            <input placeholder="lorem.ipsum@doler.com" size="40" type="email" value="" name="your-email"
              aria-required="true" />
            <label for="your-subject">Subject</label>
            <input placeholder="Lorem Ipsum Delor" size="40" type="text" value="" name="your-subject" />
            <label for="your-message">Message</label>
            <textarea placeholder="Write your inquiry here ..." cols="40" rows="4" value=""
              name="your-message"></textarea>
            <div>
              <input class="submit" type="submit" value="Send" />
            </div>
          </form>
        </div>
        <iframe
          src=" https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d357578.6549816691!2d-74.04151249562999!3d45.558708660355066!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4cc91a541c64b70d%3A0x654e3138211fefef!2zTW9udHLDqWFsLCBRQw!5e0!3m2!1sfr!2sca!4v1709004861276!5m2!1sfr!2sca"
          frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="10" width="100%"
          height="550">
        </iframe>
      </div>
    </div>
  </section>
<?php get_footer(); ?>