# TALS · TapGlobe Academy Labs · Course 1: SQL Injection Lab

A hands-on lab for the free **SQL Injection** course. It runs a fake shopping website called **CyberKart** on your own laptop. Every lab is one feature of CyberKart with a different SQL injection bug, and every lab number matches a lesson in the video course.

> ⚠️ **This app is vulnerable on purpose.** Run it only on your own computer. Never put it on a public server or a shared network. Only test systems you own or have written permission to test.

---

## What you need

- **Docker Desktop** (Windows / macOS) or **Docker Engine + Compose** (Linux)
- About 1 GB of free disk space
- A browser. Optional: **Burp Suite Community** and **sqlmap** (used in Modules 5 and 6)

## Start the lab

```bash
# 1. Download this lab (or click Code → Download ZIP on GitHub and unzip it)
git clone https://github.com/abimelsbk/tals-sql-001.git
cd tals-sql-001

# 2. Start it (the first run downloads MySQL and PHP, takes a few minutes)
docker compose up -d --build

# 3. Open the lab in your browser
http://127.0.0.1:8000
```

Then open **Lab 1.1 Setup Check**. If every row is green, you are ready.

## Everyday commands

| What | Command |
|---|---|
| Start | `docker compose up -d` |
| Stop | `docker compose down` |
| Reset everything (fresh database) | `docker compose down -v && docker compose up -d --build` |
| See logs | `docker compose logs -f` |

## Course map

| Module | Lesson | Lab | Technique |
|---|---|---|---|
| 1. Introduction & Lab Setup | 1.1 | Lab Setup Check | Setup |
| 2. SQL Basics for Hackers | 2.1 | SQL Playground | Learn SQL |
| 3. Finding SQLi & First Exploit | 3.1 | Customer Login | Authentication bypass |
| 4. In-Band SQLi | 4.1 | Product Search | UNION-based |
| | 4.2 | Stock Checker | Error-based |
| 5. Blind SQLi | 5.1 | Order Tracking | Boolean-based blind |
| | 5.2 | Newsletter Signup | Time-based blind |
| 6. Automating with sqlmap | 6.1 | Reviews API | sqlmap |
| 7. Advanced SQLi | 7.1 | News Articles | WAF / filter bypass |
| | 7.2 | My Account | Second-order |
| 8. Defence | 8.1 | Fix and Retest | Patched mode |
| 9. Final Challenge | 9.1 | Coupon Checker | Everything |

## How to use the labs

### The lab page

Every lab page has the same parts. Learn them once and you can use every lab.

| Part | What it does |
|---|---|
| **Top bar** | Lists every lab by number. Finished labs turn green. |
| **💥 Vulnerable / 🛡️ Patched** (top right) | Switches between the broken code and the fixed code. Keep it on Vulnerable till Module 8. |
| **Query view: ON / OFF** (top right) | Shows the exact SQL query that goes to the database. Keep it ON while you learn. Turn it OFF when you want a harder challenge. |
| **Your task** (top of the page) | Tells you the goal of the lab. |
| **The app** (middle) | A small part of the CyberKart shop with one SQL injection bug. This is where you attack. |
| **Hints** | Small hints, one at a time. Open them only when you are stuck. |
| **Source code** | The vulnerable code and the patched code. Read the vulnerable code to see the bug. Read the patched code to see the fix. |
| **Submit flag** | Paste the flag here. The lab checks it and marks the lesson as complete. |

### How to do a lab

1. Watch the matching video in the course. Lab 4.1 goes with the Lesson 4.1 video.
2. Open the lab from the top bar and read **Your task**.
3. Use the app like a normal user first. Look at the query in **Query view**.
4. Test it. Start with a single quote `'` or a true and false check like `AND 1=1` and `AND 1=2`.
5. Use the technique from the video to get the data.
6. Find the flag. A flag looks like `FLAG{some_text}`.
7. Paste it in **Submit flag**. The lab marks the lesson as complete. Click **Next lesson** at the bottom to move on.
8. Switch to **Patched** and try the same attack again. See why it fails.

Labs 1.1, 2.1 and 8.1 have no flag. Finish the task and click **Mark lesson complete**.

### Lab by lab

| Lab | The app | Your goal | Tools you need |
|---|---|---|---|
| 1.1 | System Status | Get every row green | Browser |
| 2.1 | SQL Playground | Run the 13 examples and learn the SQL you need | Browser |
| 3.1 | Customer Login | Log in as **admin** without the password | Browser |
| 4.1 | Product Search | Find the hidden table and dump it with UNION | Browser |
| 4.2 | Stock Checker | Leak the payment-gateway API key through database errors | Browser |
| 5.1 | Order Tracking | Read the flag one letter at a time from true and false answers | Browser, Burp Intruder or a script |
| 5.2 | Newsletter Signup | Read the flag using only the response time | Browser DevTools or Burp Repeater |
| 6.1 | Reviews API | Use sqlmap to dump the staff accounts table | sqlmap |
| 7.1 | News Articles | Get past the WAF and read the archive_flag table | Browser |
| 7.2 | My Account | Save a payload as your username and read the vault table | Browser |
| 8.1 | Retest Checklist | Switch to Patched and confirm every attack fails | Browser |
| 9.1 | Coupon Checker | The final challenge. No query view and almost no hints | Everything you learned |

Do the labs in order. Every lab uses a skill from the lab before it.

### Rules for the flags

- Every lab has its own database and its own read-only database user. One lab never gives you the flag of another lab.
- Your progress is saved in your browser session. If you close the browser, the green marks go away, but you can submit your flags again.
- Do not share flags or answers. Let others enjoy solving it.

## Using Burp Suite and sqlmap

- The lab runs on port **8000**, so Burp can keep its default proxy port **8080**.
- The lab listens on `127.0.0.1` only. Run Burp and sqlmap **on the same machine** as the lab.
- If you use a Kali VM, install Docker inside Kali and run the lab there.
- sqlmap: `pip install sqlmap`, or use the one in Kali.

## Troubleshooting

| Problem | Fix |
|---|---|
| Page does not open | Run `docker compose ps`. Both `db` and `web` should be running. Wait 30 seconds after the first start. |
| Lab 1.1 shows red rows | MySQL is still loading. Wait and refresh. If it stays red, reset the lab. |
| "port is already allocated" | Something else uses port 8000. Change `127.0.0.1:8000:80` to `127.0.0.1:8001:80` in `docker-compose.yml`. |
| My progress is gone | Progress is kept in your browser session. Closing the browser clears it. Your flags still work. |
| I broke something | Reset: `docker compose down -v && docker compose up -d --build` |

## Folder layout

```
tals-sql-001/
├── docker-compose.yml     # starts MySQL + the PHP web app
├── db/init.sql            # all lab databases, data, flags and users
├── web/Dockerfile
└── web/src/               # the CyberKart app (one file per lab: lab-4-1.php = Lesson 4.1)
    ├── lib.php            # course map (modules, lessons) and shared helpers
    └── api/reviews.php    # Lab 6.1 API target
```

---

Made by **Abimel S B Kulumala** for **TapGlobe Academy** ([@abimelsbk](https://instagram.com/abimelsbk)). Free for learning. Use these skills only on systems you own or have permission to test.
