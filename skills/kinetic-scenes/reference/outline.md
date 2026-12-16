# The outline: a video from a few lines

The format for an AI in a chat (ChatGPT, Gemini, Claude or any other) with no tools: a small JSON object that Kinetic Scenes
(Studio 0.2.15) designs, animates and opens by itself. For full control over every layer, write
[the whole scene file](scene-format.md) instead.

```text
THE OUTLINE: one JSON object. Kinetic Scenes designs and animates every beat from it.

{
  "title": "Morning coffee",
  "format": "9x16",
  "brand": { "bg": "#121212", "fg": "#F4EFE8", "accent": "#C9965B", "font": "Jost", "transition": "wipe" },
  "beats": [
    { "kind": "headline", "text": "Your coffee is *lying* to you", "sub": "Most beans were roasted months ago", "seconds": 3 },
    { "kind": "proof", "text": "14 days", "sub": "That is how long coffee stays at its best", "seconds": 3 },
    { "kind": "list", "text": "Check the bag", "items": ["A roast date", "Whole beans", "A one-way valve"], "seconds": 5 },
    { "kind": "close", "text": "Roast Lane", "lines": ["Roasted every Tuesday", "@roastlane"], "seconds": 4 }
  ]
}

KINDS OF BEAT (use only these):
- headline: "text" (2 to 8 words), optional "sub" (up to 12 words).
- list: "items" (2 to 6, each up to 5 words), optional "text" as its title.
- proof: "text" (a number, rating or very short claim), optional "sub".
- photo: "image" (an https address of a picture that really exists, or the file name of a picture the person has), optional "text" and "sub".
- split: "images" (two pictures), optional "text".
- logo: "image", optional "text".
- close: "text" (the name) and "lines" (up to 4: address, handle, website). At most one, and it must be the last beat.

OTHER FIELDS:
- "format": "9x16" (Reels, Shorts, TikTok), "1x1", "4x5" or "16x9" (YouTube, websites).
- "brand": "bg", "fg" and "accent" as hex colours ("accent" must stand out from "bg"), "font" any Google Fonts name, "transition": "slash", "wipe" or "fade".
- "seconds" on a beat: 2.5 to 5 is right; a list may take 5 to 7. The lengths add up to the length of the video, so a 60-second video needs about 14 to 18 beats, not 6 long ones.
- Put *asterisks* round the one or two words of a "text" that matter most: they take the accent colour.

MAKE IT GOOD:
- The first beat is the hook: a question, a surprise or a problem, never a greeting or the brand's name.
- One idea per beat. Vary the kinds: never more than two headline beats in a row.
- Use only facts the person gave you. Never invent numbers, reviews, prices, addresses or picture addresses.

HOW TO ANSWER:
- Give the whole outline as one JSON code block, or as a .json file if you can make files: straight quotes, no comments, nothing left out.
- Do not write a scene file with "layers", code, or a storyboard in words instead.
- Then tell the person: open https://kinetic-scenes.unysonplus.com/, choose "An answer from ChatGPT or Gemini", then paste the whole answer and press Open it, or upload the .json file if you gave one. It plays at once, every word can be edited, and Export saves the video.
- If you can run code (Python, for example), also give a link that opens the video in one click: https://kinetic-scenes.unysonplus.com/#outline= followed by the JSON on one line, percent-encoded by code (urllib.parse.quote or encodeURIComponent). Never encode it by hand.
- If they come back with a list of problems, fix them and send the whole JSON again.
```
