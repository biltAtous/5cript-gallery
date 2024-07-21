<?php //add js field validation and then remove disable from submit... ?>
    <section class="g5-p-8">
        <h1 class="g5-text-2xl">New Gallery</h1>

        <form class="g5-py-8" method="POST" action="<?php echo admin_url('admin-post.php'); ?>">
            <input type="hidden" name="action" value="gallery5criptnewaction" />
            <div class="g5-flex g5-flex-col g5-justify-center g5-gap-4">
                <h3>Title</h1>
                <input class="g5-max-w-[320px]" type="text" id="g5-title" name="title" placeholder="Title.." />
                <select name="type" id="g5-type">
                    <option value="lightbox">lightbox</option>
                    <option value="dark">dark</option>
                    <option value="mansory">mansory</option>
                </select>
                <input id="new-title-submit" class="g5-max-w-[120px] g5-cursor-pointer g5-border-2 g5-border-gray-600 g5-py-2 g5-px-4 g5-font-medium" type="submit" value="Submit" disabled />
            </div>
        </form>
    </section>
<?php