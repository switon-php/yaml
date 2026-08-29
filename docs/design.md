# Design Rationale {#design-rationale}

## Why parse before resolving variables? {#parsing-interpolation-separate}

Consider `label: ${LABEL}` with a runtime value of `Release: 2 # stable`.
Text substitution before parsing would expose the colon and comment marker to
the YAML parser. Switon builds the array first. The whole replacement becomes
one string, so it cannot add a mapping key or turn part of the value into a comment.

This order also lets the Kernel read a document’s `parameters` before constructing
the variable map. A Markdown reader can stop after parsing, leaving placeholders
in a prompt available for the application that understands them.

## Why keep a writer beside the reader? {#why-dump}

A command that changes one server in a shared configuration file should preserve
other servers’ placeholders. Start with `parse()`, update the array and call
`dump()` or `write()`. Once a token has been resolved, the writer cannot infer
whether the original value came from a variable, a default or a literal.

The writer quotes ambiguous strings and keeps a decimal point on whole-valued
floats. It can reformat an inline list as a block when the line gets long.
The writer uses double quotes when block indentation or clipping would discard spaces
or trailing line breaks. It writes small decimals without exponents so they remain floats.
Compare parsed values when checking generated configuration.

## What does the subset leave out? {#strict-subset}

An entry such as `- host: db1` is common in server lists and API descriptions.
Its first key sets the indentation for the rest of that item. Both this form
and a dash on a separate line produce the same PHP array.

The subset keeps data local to each entry. It excludes aliases, merge keys and
custom tags. Use a general YAML parser when a document depends on those features.

## See also {#see-also}

- [Syntax reference](../subset.md)
- [Load a server list](README.md#subset-shape)
- [Read Markdown metadata](README.md#frontmatter)
