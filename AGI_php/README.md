# MIR 4D — rules of AI agent operation

## Working directory

Project root:

/Users/sergejstepovoj/Desktop/mir4d

All operations must be performed relative to the project root.

Before starting work, execute:

```bash
pwd
```

Expected directory: `/Users/sergejstepovoj/Desktop/mir4d`

If the current directory is different:

```bash
cd /Users/sergejstepovoj/Desktop/mir4d
```

## MIR 4D Architecture

MIR 4D consists of at least:

- MirEngine (C++23)
- MirUI (Swift / SwiftUI)
- CBridge (C ABI between Swift and C++)
- AI (AI Inspector / AI services)
- Event Bus (Event exchange)
- Project System (MIR 4D projects)
- Mathematics (Mathematical core)
- Simulation (4D laboratory)
- Programming (Visual programming)
- Knowledge (MIR Knowledge)

## MirEngine Exports

MirEngine's export API must be located in:

```text
MirEngine/Core/Exports/
```

Primary files:

```text
MirEngineExports.h
MirEngineExports.cpp
```

If the directory is missing, it must be restored rather than creating an alternative API architecture in Swift.