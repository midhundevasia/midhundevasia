---
layout: post
title: "How my dotfiles repo works (and how to build your own)"
categories: blog
tags: [dotfiles, macos, terminal, zsh, developer-tools]
excerpt: "One folder, a few symlinks and one script: a simple system for keeping your Mac's config safe and easy to rebuild."
image: /assets/images/dotfiles-2026/05-cheat.png
---

## The afternoon my shell forgot me

I opened a new terminal and typed `claude`:

```
zsh: command not found: claude
```

Nothing had been uninstalled. An installer had replaced my `~/.zshrc` with its own, and every PATH entry and alias I relied on had stopped loading.

The real problem wasn't the installer. It was that my config files were loose files in my home folder. When one changed, nothing told me. There was no history and no backup.

So I moved them all into one repo. This post explains how that system works, simply enough that you can build your own and add your own files to it. I've also published a starter version you can copy: the [dotfiles template on GitHub](https://github.com/midhundevasia/dotfiles).

## The idea in one sentence

Every config file lives in one folder, `~/.dotfiles`, and the path your tools expect, like `~/.zshrc`, is a **symlink** that points into that folder.

A symlink is a pointer. When zsh opens `~/.zshrc`, macOS quietly opens `~/.dotfiles/home/.zshrc` instead. Your tools don't know or care. But now the real file lives in a folder you control, so you can track it in git, back it up and copy it to a new machine.

Here's what that looks like in a home folder after setup. The arrows are the links:

<figure>
  <img src="/assets/images/dotfiles-2026/03-links.png" alt="A home folder listing where .bash_profile, .gitconfig and .zshrc are links pointing into ~/.dotfiles/home, next to a backed-up .zshrc.pre-dotfiles" loading="lazy">
</figure>

## The layout

The rule that makes everything else simple: **files under `home/` sit at the same path they'd have under `~`**.

<figure>
  <img src="/assets/images/dotfiles-2026/01-repo-tree.png" alt="The dotfiles repo as a tree: Brewfile, install.sh, README, and a home folder containing .bash_profile, .zshrc, .gitconfig, .config/git/ignore and .claude/CLAUDE.md" loading="lazy">
</figure>

So `home/.zshrc` becomes `~/.zshrc`, and `home/.config/git/ignore` becomes `~/.config/git/ignore`. Nested folders work the same way. You never have to tell the script where a file goes, because the path already says.

## The script that makes the links

`install.sh` does three things for each file under `home/`:

1. Works out where it belongs, by removing `home/` from the front of its path.
2. If something is already at that spot, moves it aside with a `.pre-dotfiles` ending, so nothing is ever deleted.
3. Creates the symlink.

The heart of it is just a few lines:

```bash
SRC="$PWD/home"
find "$SRC" -type f | while read -r f; do
  dst="$HOME/${f#"$SRC"/}"                       # home/.zshrc -> ~/.zshrc
  [ "$(readlink "$dst")" = "$f" ] && continue    # already linked
  mkdir -p "$(dirname "$dst")"
  [ -e "$dst" ] && mv "$dst" "$dst.pre-dotfiles" # back up what's there
  ln -s "$f" "$dst"
done
```

The full script is in the [template repo](https://github.com/midhundevasia/dotfiles/blob/main/install.sh). Here it is on the first run. Notice it found an existing `.zshrc` and kept a copy:

<figure>
  <img src="/assets/images/dotfiles-2026/02-install.png" alt="install.sh output: linked each file, and backed up the existing ~/.zshrc as ~/.zshrc.pre-dotfiles" loading="lazy">
</figure>

You can run it as often as you like. Files that are already linked are skipped.

It also has a `--check` mode, which I've shortened to the alias `dotcheck`. Some apps save by writing a new file over the link. When that happens, your changes stop reaching the repo and nothing warns you. `dotcheck` catches it, and running `install.sh` again repairs it:

<figure>
  <img src="/assets/images/dotfiles-2026/04-dotcheck.png" alt="dotcheck warning that ~/.gitconfig was replaced by a real file; install.sh backing it up and re-linking it; dotcheck then reporting all dotfiles linked" loading="lazy">
</figure>

## The Brewfile: your apps, as a list

Config files are only half of a setup. The other half is the software.

A `Brewfile` is a plain list that Homebrew understands:

```ruby
brew "git"
brew "fzf"
cask "visual-studio-code"
```

Two commands keep it in sync:

```bash
brew bundle dump --force --file=Brewfile   # write down what's installed now
brew bundle --file=Brewfile                # install everything on the list
```

The first captures your current Mac. The second rebuilds it somewhere else.

## A thin .zshrc and a shared .bash_profile

Inside the shell files I follow one convention, and it's the one that caused my original problem.

My aliases and functions live in `~/.bash_profile`, which both bash and zsh can load. `~/.zshrc` stays thin: it only holds zsh-specific settings, and ends with one line that loads the shared file:

```bash
[ -f ~/.bash_profile ] && source ~/.bash_profile
```

That's the line the installer removed. Now that both files are in the repo, a change like that shows up straight away when I look at what's changed, and I can put the line back in seconds.

## Never forget an alias: cheat

Once you have a few dozen aliases, remembering them is the hard part. So the system includes a small command called `cheat`. Type it, or press **Option+/** anywhere on the prompt, and you get a searchable list of every alias and function, with its section and a short description:

<figure>
  <img src="/assets/images/dotfiles-2026/05-cheat.png" alt="The cheat picker: a searchable list of aliases grouped by section, each with its command and a one-line description" loading="lazy">
</figure>

You can search by name or by what it does. Typing "folder" finds everything to do with folders:

<figure>
  <img src="/assets/images/dotfiles-2026/06-cheat-search.png" alt="cheat filtered by the word &quot;folder&quot;, showing the navigation aliases and mkcd" loading="lazy">
</figure>

Press Enter, and the command lands on your prompt, ready to run.

There's no separate list to maintain. `cheat` reads `.bash_profile` itself: the `# ---------- Section ----------` headers become the groups, and the `# comment` after each alias becomes its description.

## Adding your own file

This is the part you'll use most. Say you want your Vim config in the system:

```bash
# 1. Move the real file into the repo, at the same path under home/
mv ~/.vimrc ~/.dotfiles/home/.vimrc

# 2. Create the link
~/.dotfiles/install.sh
```

<figure>
  <img src="/assets/images/dotfiles-2026/07-add-file.png" alt="Moving .vimrc into the repo, running install.sh, readlink showing the link, and git status showing the new file" loading="lazy">
</figure>

That's it. `~/.vimrc` is now a link, and git sees the new file, ready to save.

It works the same way for files deep inside folders. A VS Code settings file goes to `home/Library/Application Support/Code/User/settings.json`, because that's its path under `~`.

## Adding your own alias

Aliases go at the end of `home/.bash_profile`, under a section called `My aliases`. Give each one a `# comment`:

```bash
alias serve='python3 -m http.server'  # share this folder
```

Run `reload`, and it's ready. It also shows up in `cheat` straight away:

<figure>
  <img src="/assets/images/dotfiles-2026/08-new-alias.png" alt="Adding a serve alias to .bash_profile, reloading the shell, and finding it in cheat under My aliases" loading="lazy">
</figure>

A few rules about what *not* to add to the repo:

- **No secrets.** No private keys, tokens or passwords. `~/.ssh/config` is fine; the keys it points to are not. Keep your own copy of the repo private anyway.
- **No files an app rewrites constantly.** If an app keeps overwriting its settings file, the link will keep breaking. Look for an import or "profile" file that the app reads instead.
- **Always edit the file in the repo**, `~/.dotfiles/home/...`, rather than through the link. It's the same file, but some editors replace the link when they save.

## Saving changes with one command

I got tired of typing the commands to save, so the system has a small function:

```bash
# dotsave "message" -> save the Brewfile, then commit and push this repo
dotsave() { (cd ~/.dotfiles \
  && brew bundle dump --force --file=Brewfile \
  && git add -A && git commit -m "${*:-update dotfiles}" && git push); }
```

After changing anything, I run `dotsave "Add vimrc"`, and both the config and the app list are saved.

## One more file: notes for my AI agent

Since everything in `home/` gets linked, the system works for any tool that reads a config file, including AI coding agents. I keep `~/.claude/CLAUDE.md` in the repo. It's a plain list of how my machine is set up and how I like to work, and Claude Code reads it at the start of every session. Because it's in the repo, it moves with me to every Mac, like my shell config does.

## Setting up a new Mac

With all of this in place, a new machine takes four steps:

1. Install Homebrew.
2. Clone your repo to `~/.dotfiles`.
3. Run `brew bundle --file=~/.dotfiles/Brewfile` to install your apps.
4. Run `~/.dotfiles/install.sh` to link your config.

Open a new terminal, and it's your setup.

## Start small

You don't need to move everything on day one. Make your own copy of the template, put your name in `.gitconfig`, and run `install.sh`. Then add a file whenever you next change one, and run `dotcheck` now and then.

Open the [dotfiles template on GitHub](https://github.com/midhundevasia/dotfiles), click **Use this template**, and it's yours.

Once your setup is in a repo, an installer replacing a file is a two-minute fix instead of an afternoon.
