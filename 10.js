mongosh

# Create/Switch to Database
use studentDB

# CREATE - Insert Documents
db.students.insertOne({ name: "Monish", age: 21, course: "CSE" })
db.students.insertMany([
  { name: "Asha", age: 20, course: "ECE" },
  { name: "Ravi", age: 22, course: "ME" },
  { name: "Divya", age: 19, course: "EEE" }
])

# READ - Find Documents
db.students.find()
db.students.find({ course: "CSE" })
db.students.find({}, { name: 1, course: 1, _id: 0 })

# UPDATE - Modify Documents
db.students.updateOne({ name: "Monish" }, { $set: { course: "AI & ML" } })
db.students.updateMany({ age: { $gt: 20 } }, { $set: { status: "Senior" } })

# DELETE - Remove Documents
db.students.deleteOne({ name: "Divya" })
db.students.deleteMany({ course: "ECE" })
db.students.deleteMany({})