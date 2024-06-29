<?php ?>
<h1>New Gallery</h1>

    <form method="POST" action="<?php echo admin_url( 'admin-post.php' ); ?>">
        <input type="hidden" name="action" value="gallery5criptnewaction" />
        <div class="g5-flex g5-flex-col g5-justify-center g5-gap-4">
            <h3>Title</h1>
            <input class="g5-max-w-[320px]" type="text" id="g5-title" name="title" />
            <select name="type" id="g5-type">
                <option value="lightbox">lightbox</option>
            </select>
            <input class="g5-max-w-[120px]" type="submit" value="Submit" />
        </div>
    </form>
<?php