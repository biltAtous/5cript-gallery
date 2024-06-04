<?php ?>
<h1>New Gallery</h1>

    <form method="POST" action="<?php echo admin_url( 'admin-post.php' ); ?>">
        <input type="hidden" name="action" value="gallery5criptnewaction" />
        <div style="display:flex; flex-direction:column; justify-content:center; gap:4px;">
            <h3>Title</h1>
            <input style="max-width:320px;" type="text" id="title" name="title" />
            <select name="type" id="type">
                <option value="lightbox">lightbox</option>
            </select>
            <input style="max-width:120px;" type="submit" value="Submit" />
        </div>
    </form>
<?php