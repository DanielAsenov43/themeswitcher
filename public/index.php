<?php
require_once("../vendor/autoload.php");
use GuzzleHttp\Client;
session_start();
$query = isset($_SESSION["QUERY"]) ? $_SESSION["QUERY"] : "Blue";

$colors = array();

$title = "";
$tags = array();
$likes = 0;
$date = null;

function getColors(string $query): array
{
    $URL = "https://colormagic.app/api/palette/search?q=$query";
    $client = new Client();
    $response = $client->request("GET", $URL);
    $content = (array) json_decode($response->getBody());
    return $content;
}

function chooseColorPalette(array $colorList): void
{
    global $colors, $title, $tags, $likes, $date;
    $obj = array_rand($colorList);
    $colors = $colorList[$obj]->colors;
    $title = $colorList[$obj]->text;
    $tags = $colorList[$obj]->tags;
    $likes = $colorList[$obj]->likesCount ?? 0;
    $dateString = $colorList[$obj]->createdAt;
    $date = date(explode("T", $dateString)[0]) ?? null;
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["change-theme"])) {
    $query = $_GET["color"];
    $_SESSION["QUERY"] = $query;
}

try {
    $colors = getColors($query);
    chooseColorPalette($colors);
} catch(Exception $exception) {
    echo "Espere, por favor";
    header("Refresh:0; url=./index.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tema | <?php echo $title; ?></title>
    <style>
        :root {
            --header-height: 50px;
            --footer-height: 100px;
            --side-margin: 50px;

            --color-main-1:
                <?php echo $colors[0]; ?>
            ;
            --color-main-2:
                <?php echo $colors[1]; ?>
            ;
            --color-main-3:
                <?php echo $colors[2]; ?>
            ;
            --color-secondary-1:
                <?php echo $colors[3]; ?>
            ;
            --color-secondary-2:
                <?php echo $colors[4]; ?>
            ;
        }
        @media screen and (min-width: 1500px) {
            body {
                zoom: 140%;
            }
        }
        @media screen and (max-width: 1500px) {
            body {
                zoom: 120%;
            }
        }
        @media screen and (max-width: 1200px) {
            body {
                zoom: 100%;
            }
        }
        body {
            margin: 0;
            background-color: var(--color-main-2);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: grid;
            grid-template-rows: var(--header-height) minmax(calc(100vh - var(--header-height) - var(--footer-height)), 1fr) var(--footer-height);

            /* * {
                border: red 1px solid !important;
                box-sizing: border-box;
            } */
        }

        header {
            height: var(--header-height);
            display: flex;
            justify-content: center;
            background-color: var(--color-main-1);
            color: var(--color-secondary-2);

            section {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                height: 100%;
                width: calc(100% - var(--side-margin) * 2);

                .left {
                    text-align: center;
                    margin: auto;
                    margin-left: 10px;
                }

                .center {
                    text-align: center;
                    margin: auto;

                    .title {
                        text-transform: capitalize;
                        font-weight: bold;
                    }
                }

                .right {
                    user-select: none;
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);

                    a {
                        text-decoration: none;
                        text-align: center;
                        position: relative;
                        transition: ease-out 0.1s;
                        color: var(--color-secondary-2);

                        span {
                            position: absolute;
                            left: 50%;
                            top: 50%;
                            translate: -50% -50%;
                        }

                        &:hover {
                            transform: translateY(-3px);

                            &::after {
                                content: "";
                                position: absolute;
                                width: 100%;
                                height: 3px;
                                left: 50%;
                                top: 100%;
                                translate: -50% -10%;
                                background-color: var(--color-secondary-2);
                            }
                        }
                    }
                }
            }
        }

        main {
            margin: 0;

            .title {
                height: 300px;
                background-color: var(--color-main-2);
                border: var(--color-main-2) 1px solid;
                box-sizing: border-box;
                position: relative;

                h1 {
                    color: var(--color-secondary-2);
                    font-size: 5rem;
                    margin: 35px var(--side-margin);
                    text-shadow: 3px 3px 0 var(--color-main-3);
                }

                form {
                    position: absolute;
                    display: flex;
                    flex-direction: row;
                    bottom: 40px;
                    right: var(--side-margin);
                    height: 50px;
                    transition: ease-out 0.1s;
                    border-radius: 7px;

                    input {
                        border: none;
                        border-radius: 5px 0 0 5px;
                        padding-left: 20px;
                        font-size: 1.2rem;
                        background-color: var(--color-secondary-2);
                        color: var(--color-main-2);
                        transition: ease-out 0.1s;

                        &:focus {
                            outline: none;
                            background-color: white;
                            color: black;
                        }
                    }

                    button {
                        padding: 10px 15px;
                        font-size: 1.2rem;
                        background-color: var(--color-secondary-2);
                        border: none;
                        border-radius: 0 5px 5px 0;
                        color: var(--color-main-2);
                        border-left: var(--color-main-2) 5px solid;

                        &:hover {
                            cursor: pointer;
                        }
                    }

                    &:has(button:hover) {
                        cursor: pointer;
                        box-shadow: 5px 5px 0 var(--color-main-3);
                        translate: -2px -2px;
                        color: var(--color-main-3);

                        button {
                            border-left: var(--color-main-3) 5px solid;
                        }
                    }
                }
            }

            .banner {
                height: 100px;
                background: var(--color-main-3);
                font-size: 1.5rem;
                font-weight: bold;
                position: relative;

                div {
                    position: absolute;
                    left: 50%;
                    top: 50%;
                    translate: -50% -50%;
                    color: var(--color-main-1);
                    display: flex;
                    flex-direction: row;
                    justify-content: center;
                    align-items: center;
                    gap: 1em;

                    .likes {
                        color: var(--color-secondary-1);
                        background-color: var(--color-main-2);
                        padding: 5px 10px;
                        border-radius: 5px;
                        box-shadow: 5px 5px 0 var(--color-secondary-1);

                        .icon {
                            user-select: none;
                        }
                    }
                }
            }

            .content {
                user-select: none;
                height: auto;
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                justify-content: center;
                gap: 1em;
                padding: var(--side-margin);

                .card {
                    width: 100%;
                    height: 200px;
                    background-color: var(--color-secondary-1);
                    color: var(--color-main-2);
                    border-radius: 5px;
                    overflow: hidden;
                    transition: ease-out 0.1s;

                    .image {
                        width: 100%;
                        height: 150px;
                        background-color: var(--color-secondary-2);
                        position: relative;

                        span {
                            position: absolute;
                            left: 20px;
                            bottom: 10px;
                            font-size: 2rem;
                            font-weight: bold;
                            text-transform: capitalize;
                        }
                    }

                    &:hover {
                        cursor: pointer;
                        box-shadow: 5px 5px 0 var(--color-main-3);
                        color: var(--color-main-3);
                        translate: -3px -3px;
                    }
                }
            }
        }

        footer {
            background-color: var(--color-main-1);
            color: var(--color-secondary-2);

            section {
                position: relative;
                height: 100%;

                span {
                    position: absolute;
                    left: 50%;
                    top: 50%;
                    translate: -50% -50%;
                }
            }
        }
    </style>
</head>

<body>
    <header>
        <section>
            <div class="left">
                <span>More text</span>
            </div>
            <div class="center">
                <span class="title"><?php echo $tags[array_rand($tags)] ?? "Cool theme"; ?></span>
            </div>
            <div class="right">
                <a href="#"><span>Home</span></a>
                <a href="#"><span>Info</span></a>
                <a href="#"><span>Contacto</span></a>
                <a href="#"><span>About</span></a>
            </div>
        </section>
    </header>
    <script>

    </script>
    <main>
        <section class="title">
            <h1><?php echo $title; ?></h1>
            <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="get">
                <input type="text" name="color" placeholder="Theme..." value="<?php echo $query; ?>" required />
                <button type="submit" name="change-theme">Check it out →</button>
            </form>
        </section>
        <section class="banner">
            <div>
                <span class="likes">
                    <?php echo $likes; ?> <span class="icon">♥</span>
                </span>
                <span>
                    <?php print_r($date); ?>
                </span>
            </div>
        </section>
        <section class="content">
            <?php
            foreach ($tags as $tag) {
                ?>
                <div class="card">
                    <div class="image"><span><?php echo $tag ?></span></div>
                </div>
                <?php
            }
            ?>
        </section>
    </main>
    <footer>
        <section>
            <span>Some other text</span>
        </section>
    </footer>
</body>

</html>