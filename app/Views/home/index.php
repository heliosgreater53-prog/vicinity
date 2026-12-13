<?php $this->extend('layouts.main'); ?>

        <div class="feed-content">
          <div class="composer">
            <div class="composer-upper">
              <div class="composer-profile">
                <p class="profile-initial"><?= e(strtoupper(substr(auth()->user()->name ?? 'JD', 0, 2))) ?></p>
              </div>
              <div class="composer-link">
                <a href="/posts/create"> What's happening in your community? </a>
              </div>
            </div>
            <div class="composer-lower">
              <button type="button" class="composer-button" onclick="window.location.href='/posts/create'">
                <i class="fa-solid fa-image"></i>
                <span>Image</span>
              </button>
              <button type="button" class="composer-button" onclick="window.location.href='/posts/create'">
                <i class="fa-solid fa-video"></i>
                <span>Video</span>
              </button>
              <button type="button" class="composer-button" onclick="window.location.href='/events/create'">
                <i class="fa-solid fa-calendar-days"></i>
                <span>Event</span>
              </button>
            </div>
          </div>
          <div class="posts">
            <?php if (!empty($posts)): ?>
              <?php foreach ($posts as $post): ?>
                <?php
                  $postAuthor = $post->user();
                  $authorCommunity = $postAuthor ? $postAuthor->communityLabel() : '';
                ?>
                <article class="post" id="post-<?= (int) $post->id ?>" data-post-id="<?= (int) $post->id ?>">
                  <div class="post-header">
                    <div class="post-user-info">
                      <div class="post-profile">
                        <p class="profile-initials"><?= e(strtoupper(substr($postAuthor->name ?? 'JD', 0, 2))) ?></p>
                      </div>
                      <div class="post-info">
                        <p class="name"><?= e($postAuthor->name ?? 'Community Member') ?></p>
                        <p class="post-meta">
                          <?php if ($authorCommunity !== '' && $authorCommunity !== 'No community set'): ?>
                            <?= e($authorCommunity) ?> &bull;
                          <?php endif; ?>
                          <?= date('M j, Y', strtotime($post->created_at)) ?>
                        </p>
                      </div>
                    </div>
                    <div class="post-menu">
                      <button class="post-menu-btn" aria-label="Post options">
                        <i class="fa-solid fa-ellipsis"></i>
                      </button>
                      <div class="post-menu-dropdown">
                        <a href="#" class="post-menu-item">
                          <i class="fa-solid fa-thumbtack"></i>
                          <span>Pin post</span>
                        </a>
                        <a href="#" class="post-menu-item danger">
                          <i class="fa-solid fa-flag"></i>
                          <span>Report</span>
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="post-content">
                    <p class="post-text"><?= nl2br(e($post->content)) ?></p>
                    <?php if (!empty($post->media_url)): ?>
                      <div class="post-image">
                        <img src="<?= e($post->media_url) ?>" alt="Post image" />
                      </div>
                    <?php endif; ?>
                  </div>
                  <div class="post-actions">
                    <button class="post-action-btn">
                      <i class="fa-regular fa-thumbs-up"></i>
                      <span><?= (int) ($post->likes_count ?? 0) ?> Likes</span>
                    </button>
                    <button class="post-action-btn">
                      <i class="fa-regular fa-comment"></i>
                      <span><?= (int) ($post->comments_count ?? 0) ?> Comments</span>
                    </button>
                    <button class="post-action-btn">
                      <i class="fa-solid fa-share-nodes"></i>
                      <span>Share</span>
                    </button>
                  </div>
                </article>
              <?php endforeach; ?>
            <?php else: ?>
              <?php
                $me = auth()->user();
                $myCommunity = $me ? $me->communityLabel() : 'No community set';
              ?>
              <div style="background:var(--surface);border:1px solid var(--border-light);border-radius:var(--r-xl);padding:3rem 1.5rem;text-align:center;color:var(--text-3);">
                <i class="fa-solid fa-house-chimney-user" style="font-size:2.2rem;color:var(--accent);opacity:0.75;margin-bottom:.75rem;display:block;"></i>
                <h3 style="margin:0 0 .4rem;color:var(--text-1);font-size:1.1rem;">No posts in your community yet</h3>
                <p style="margin:0 auto 1.25rem;max-width:400px;font-size:.92rem;color:var(--text-2);line-height:1.5;">
                  <?php if ($myCommunity === 'No community set'): ?>
                    You haven't set a community yet. Update your community in Settings or share the first post!
                  <?php else: ?>
                    Be the first neighbor in <strong><?= e($myCommunity) ?></strong> to share an update!
                  <?php endif; ?>
                </p>
                <a href="/posts/create" class="btn-create-group" style="display:inline-flex;align-items:center;gap:.5rem;padding:.65rem 1.35rem;background:var(--accent);color:#fff;border-radius:var(--r-md);text-decoration:none;font-weight:600;font-size:.9rem;">
                  <i class="fa-solid fa-pen"></i> Create Post
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>
