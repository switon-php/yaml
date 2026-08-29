# YAML FAQ {#yaml-faq}

### Why did a list item become a mapping? {#sequence-mappings}

`- name: primary` defines a mapping with a `name` key. For the literal text use
`- 'name: primary'`. In `- https://example.com/docs#intro` the colon is followed by
a slash, so the URL stays a string.

### When does `#` start a comment? {#hash-comments}

In a plain value, a hash at the start or after a space starts a comment.
Quote colors and tags that begin with a hash, including items in inline lists.

```yaml
url: /docs#setup # link to a section
color: '#abc'    # literal color
tags: ['#php', 'C#', 'issue #42']
note: |-
  # This line is part of the text.
```

Here `url` keeps `#setup`. Writing `color: #abc` would leave the value empty.
In a block scalar, indented content is text even when it begins with `#`.

### How do I keep spaces and line breaks? {#block-whitespace}

Use `|` for literal lines and `>` for a paragraph. A more-indented line in a folded
paragraph separates the surrounding lines. Use `|+` to keep multiple final line breaks.
For a tab in a value, write `"a\tb"` using a backslash and the letter `t`.

### Why did my number become a string? {#placeholder-strings}

A plain `port: 5432` is an integer. A replacement in `port: ${PORT}` is text,
even when the caller supplies an integer. Validate and convert it at the point
that needs a number. Plain `007` and `1e3` also remain strings in this subset.

### Why did a quoted placeholder still expand? {#why-two-steps}

Quote style disappears during parsing. Use `parse()` to keep tokens literal.
Both `read()` and `load()` expand placeholders in parsed string values, including
single-quoted text. Replacement text is never expanded a second time.

### Why did my default apply? {#placeholder-types}

A missing variable, an empty string, a null or a non-scalar value uses the default.
Zero and false produce `'0'` and `'false'`. Use `${NAME:-}` for an empty default.
Without a default, a missing or empty value raises `YamlParseException`.

### Why does a second key fail when the first value was empty? {#duplicates-and-empty}

An empty value still defines a key. Each key can appear only once in a mapping.
Separate list items can each have a `name` key. Blank or comment-only input returns `[]`.

### Can I use a full YAML document? {#full-yaml-library}

Check the [subset](../subset.md) first. Use block mappings and sequences, and
keep inline lists to a single level of scalars. Anchors, aliases, merge keys,
tags, flow mappings and multiple documents are outside the supported syntax.

## See also {#see-also}

- [Choose between parsing and loading](README.md#quick-start)
- [Edit a template without saving resolved values](README.md#write-config-yaml)
