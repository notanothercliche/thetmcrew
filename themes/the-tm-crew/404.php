<?php
/**
 * Template Name: Not found
 * Description: Page template 404 Not found.
 *
 */

get_header();

$search_enabled = get_theme_mod( 'search_enabled', '1' ); // Get custom meta-value.
?>
<div id="page-wrapper">
<section class="error-404 not-found">
    <header>
        <h1 class="page-title entry-title" itemprop="headline">Nothing found</h1>
    </header>
    <div class="page-content entry-content align-center">
        <p>It looks like nothing was found at this location. Maybe try a search?</p>
        <div class="searchform">
			<form method="get" action="/" itemprop="potentialAction" itemscope="" itemtype="https://schema.org/SearchAction">
                <input type="text" name="s" class="search-field" value="" placeholder="Search...">
                <button class="submit" title="Go"><i class="fa fa-search"></i></button>
            </form>
        </div><!-- .searchsearch -->
    </div><!-- .page-content -->
</section>
</div><!-- pagewrappe  -->
<?php
get_footer();