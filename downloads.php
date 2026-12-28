<?php
  $page_title = "Downloads";
  $assetData = json_decode(file_get_contents("qm-version.json") ?? '{"installers": []}');
  // Get installer data.
  $x64InstallerData = array_filter($assetData->installers, function($installerData) {
    return isset($installerData->architecture) && $installerData->architecture === "x64";
  });
  $x64InstallerData = reset($x64InstallerData);
  
  $x86InstallerData = array_filter($assetData->installers, function($installerData) {
    return isset($installerData->architecture) && $installerData->architecture === "x86";
  });
  $x86InstallerData = reset($x86InstallerData);
  
  $amd64InstallerData = array_filter($assetData->installers, function($installerData) {
    return isset($installerData->architecture) && $installerData->architecture === "amd64";
  });
  $amd64InstallerData = reset($amd64InstallerData);

  $arm64InstallerData = array_filter($assetData->installers, function($installerData) {
    return isset($installerData->architecture) && $installerData->architecture === "arm64";
  });
  $arm64InstallerData = reset($arm64InstallerData);

?>
<!DOCTYPE html>
<html lang="en">
  <?php include 'head.php'; ?>
  <body>
    <div id="canvas">
      <div id="radial-1"></div>
      <div id="radial-2"></div>
    </div>
    <?php include 'header.php'; ?>
    <main>
      <section class="container">
        <h1 class="container-header">Purchase QuizMachine</h1>
        <p class="container-text">
          To unlock all features of QuizMachine, you'll need to purchase a user key. This includes a lifetime of free upgrades!
        </p>
        <p>Not ready to buy? Download a version of QuizMachine to try with limited functionality.</p>
        <div class="downloads-container">
          <img class="download-card--icon--small" src="/assets/images/windows.png" alt="Microsoft Windows icon." />
          <?php
          // <!-- <p>or</p> -->
          // <img class="download-card--icon--small" src="/assets/images/ubuntu-logo.svg" alt="Ubuntu icon." />
          // <!-- <p>or</p> -->
          // <img class="download-card--icon--small" src="/assets/images/raspberry-pi.svg" alt="Raspberry Pi icon." />
          ?>
        </div>

        <a
          href="/store/order-form.php"
          class="button"
        >
        Purchase Key 
        </a>
        
      </section>

      <section class="container">
        <h1 class="container-header">Download For Windows</h1>
        <?php if ($x64InstallerData || $x86InstallerData) : ?>
          <div class="downloads-container">
            <?php if ($x64InstallerData) : ?>
              <div class="download-card">
                <h4>Windows 64-Bit (x64)</h4>
                <img class="download-card--icon" src="/assets/images/windows.png" alt="Microsoft Windows icon." />
                <a href="<?= $x64InstallerData->url ?>" class="button">Download &nbsp; <?= $x64InstallerData->version ?></a>
                <?php if ($x64InstallerData->sha1sum) : ?>
                  <button class="copy--sha1" data-sha1="<?= $x64InstallerData->sha1sum ?>"><img class="icon" src="/assets/images/copy.svg" />Copy SHA1 Hash</button>
                <?php endif ?>
                <small>
                  <a class="download-card--link" href="/assets/downloads/QuizMachine Documentation v.6.0.0.pdf">
                    <img class="download-card--icon--inline" src="/assets/images/pdf-file.png" alt="PDF icon." />
                    Download PDF Manual
                  </a>
                </small>
              </div>
            <?php endif ?>
            <?php if ($x86InstallerData) : ?>
              <div class="download-card">
                <h4>Windows 32-Bit (x86)</h4>
                <img class="download-card--icon" src="/assets/images/windows.png" alt="Microsoft Windows icon." />
                <a href="<?= $x86InstallerData->url ?>" class="button">Download &nbsp; <?= $x86InstallerData->version ?></a>
                <?php if ($x86InstallerData->sha1sum) : ?>
                  <button class="copy--sha1" data-sha1="<?= $x86InstallerData->sha1sum ?>"><img class="icon" src="/assets/images/copy.svg" />Copy SHA1 Hash</button>
                <?php endif ?>
                <small>
                  <a class="download-card--link" href="assets\downloads\QuizMachine Documentation v.5.0.0.pdf">
                    <img class="download-card--icon--inline" src="/assets/images/pdf-file.png" alt="PDF icon." />
                    Download PDF Manual
                  </a>
                </small>
              </div>
            <?php endif ?>
          </div>
          <div class="download-card" style="margin-top:5em; ">
            <svg style="fill:white; stroke:white; height: 2em; border-radius: 100%; box-shadow: 0 0 0px 2px white; margin: 5px;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M224 224C224 171 267 128 320 128C373 128 416 171 416 224C416 266.7 388.1 302.9 349.5 315.4C321.1 324.6 288 350.7 288 392L288 416C288 433.7 302.3 448 320 448C337.7 448 352 433.7 352 416L352 392C352 390.3 352.6 387.9 355.5 384.7C358.5 381.4 363.4 378.2 369.2 376.3C433.5 355.6 480 295.3 480 224C480 135.6 408.4 64 320 64C231.6 64 160 135.6 160 224C160 241.7 174.3 256 192 256C209.7 256 224 241.7 224 224zM320 576C342.1 576 360 558.1 360 536C360 513.9 342.1 496 320 496C297.9 496 280 513.9 280 536C280 558.1 297.9 576 320 576z"/></svg> 
            <p style="margin-top: 5px; font-size: 1.2em">
              How do I check my Windows version?
            </p>
            <ol style="margin-top:0px;">
              <li>Select Start and then select Settings > System > About.
              <li>Under "Device Info", look for the value next to "System Type".
            </ol>
          </div>

        <?php else : ?>
            <h3>Coming Soon!</h3>
          <?php endif ?>
      </section>

      
        <section class="container">
          <h1 class="container-header">Download For Linux</h1>
          <?php 
            $showLinux = false; 
            if ( $showLinux && ($amd64InstallerData || $arm64InstallerData)) : ?>
            <div class="downloads-container">
              <?php if ($amd64InstallerData) : ?>
                <div class="download-card">
                  <h4>Ubuntu 24.04 LTS+ (amd64)</h4>
                  <img src="/assets/images/ubuntu-logo.svg" alt="Ubuntu icon." />
                  <a href="<?= $amd64InstallerData->url ?>" class="button">Download &nbsp; <?= $amd64InstallerData->version ?></a>
                  <?php if ($amd64InstallerData->sha1sum) : ?>
                    <button class="copy--sha1" data-sha1="<?= $amd64InstallerData->sha1sum ?>"><img class="icon" src="/assets/images/copy.svg" />Copy SHA1 Hash</button>
                  <?php endif ?>
                </div>
              <?php endif ?>
              <?php if ($arm64InstallerData) : ?>
                <div class="download-card">
                  <h4>Raspberry Pi (arm64)</h4>
                  <img class="download-card--icon" src="/assets/images/raspberry-pi.svg" alt="Raspberry Pi icon." />
                  <a href="<?= $arm64InstallerData->url ?>" class="button">Download &nbsp; <?= $arm64InstallerData->version ?></a>
                  <?php if ($arm64InstallerData->sha1sum) : ?>
                    <button class="copy--sha1" data-sha1="<?= $arm64InstallerData->sha1sum ?>"><img class="icon" src="/assets/images/copy.svg" />Copy SHA1 Hash</button>
                  <?php endif ?>
                  </div>
              <?php endif ?>
            </div>
            <p><small>⚠️ Version 6 Linux manual coming soon. ⚠️</small></p> 
          <?php else : ?>
            <h3>Coming Soon!</h3>
          <?php endif ?>
        </section>
      
  <?php
      // <section class="container">
      //   <h1 class="container-header">Download a Free User Manual</h1>

      //   <p class="container-text">
      //     QuizMachine User Manual (PDF) Version 4.0.0 includes instructions for
      //     QMServer; contact us at <u>orders@quizstuff.com</u> for more
      //     information about using QMServer.
      //   </p>

      //   <img src="/assets/images/pdf-file.png" alt="PDF icon." />
      //   <a href="assets/downloads/Quizmachine Users Guide v.4.0.0.pdf" class="button">Download the User Manual</a>
      // </section>
  ?>
    </main>

    <?php include 'footer.php'; ?>
  </body>
</html>
