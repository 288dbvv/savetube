# Introduction

## Project goals

The first point of the introduction to the project documentation begins with a statement of the goals set for the project.  

1. This project was created with the goal of demonstrating that, using the PHP programming language as a basis, the Telegram bot API, Docker containerization tools, and ffmpeg for processing adaptive formats after interacting with the YouTube API, one can create a homemade Telegram bot that can download videos from YouTube with various quality characteristics.  

The project is currently being refined, as the Telegram bot API has a limit of 50 MB per video. There are also plans to expand its functionality and interface.  

To overcome this limitation, an experimental feature will be developed, based on the tdlib library, to implement a native Telegram client at the software level.  

2. Regarding tdlib, the task is complex, as PHP wasn't originally designed to handle tasks that are more easily solved through multithreading/asynchrony, and which don't mimic these process-handling methods as implemented in other languages — something I encountered while developing in PHP. Therefore, this point is also part of the project's goals: to demonstrate that using non-standard tools, it is possible to create functionality that would otherwise be difficult or impossible to implement using existing tools.  

Also from myself:
> The project initially had no meaning, it was purely the fruit of enthusiasm, but during the development and in the encounter with various levels of problems, it acquired its own philosophy, which I put into it, in the course of solving these problems.  

## Functions and amenities

Each part of a project performs its own task, regardless of the level of tangibility: be it a line in individual parts of the code, or interactions between entire algorithms, containers, classifiers, services, and reactions between interactions and their sets within the project architecture.  

> And so, when you don't feel like reading the previous paragraph, the question arises: is there a way to simplify all this, to do it without unnecessary fluff? Answer: That's the essence of the project: take something complex, shove it into a box, make holes, and thread ropes through them that can be easily pulled to achieve the desired result.  

The core functionality stems from the project's initial goal: downloading YouTube videos via a Telegram bot.  

### The basic functionality also includes: 

*  Adjust video quality in any format (720, 1080, 2K, 4K, etc.)
*  Preparing videos for downloading to any device

Also, since the project is implemented through a Telegram bot (the project interface), its convenience follows from this.

### What are the advantages of the project:

1. It's easy to find on Telegram
1. It has no ads or restrictions
1. You can download the video simply by sharing it on YouTube with a bot
1. There is no need to do anything clever with links in the browser

> And for developers: you can download this project, understand its "insides" using the documentation, and either customize the project for yourself or become a participant in the development.